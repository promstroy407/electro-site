<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\LeadStatus;
use App\Jobs\ExportLeadToTenderRadar;
use App\Jobs\SendLeadNotifications;
use App\Models\Lead;
use App\Services\TenderRadar\TenderRadarExporter;
use Illuminate\Contracts\Bus\Dispatcher;

/**
 * Приём заявки: сохранить и поставить в очередь уведомления и передачу
 * в воронку «Тендер-Радара».
 * Посетитель не ждёт отправки писем и сообщений, а сбой мессенджера
 * не теряет заявку — она уже в базе. Спам сохраняется закрытым и без
 * уведомлений.
 */
final readonly class LeadIntake
{
    public function __construct(
        private PhoneNormalizer $phones,
        private Dispatcher $bus,
        private Calculator $calculator,
        private TenderRadarExporter $tenderRadar,
        private SpamDetector $spam,
    ) {}

    public function accept(LeadSubmission $submission): Lead
    {
        // Снимок ставок на момент отправки: потом их могут поменять в админке.
        $estimate = $submission->estimateAreaM2 !== null
            ? $this->calculator->estimate($submission->estimateAreaM2, $submission->estimateRateIds)
            : null;
        $isSpam = $this->spam->isSpam($submission);

        $lead = Lead::query()->create([
            'service_id' => $submission->serviceId,
            'name' => $submission->name,
            'phone' => $this->phones->normalize($submission->phone),
            'email' => $submission->email,
            'organization' => $submission->organization,
            'facility' => $submission->facility,
            'message' => $submission->message,
            'status' => $isSpam ? LeadStatus::Closed : LeadStatus::New,
            'manager_note' => $isSpam ? SpamDetector::NOTE : null,
            'source_url' => $submission->sourceUrl,
            'origin' => $submission->origin,
            'estimate_area_m2' => $estimate?->areaM2,
            'estimate_items' => $estimate?->itemsForStorage(),
            'consent_at' => now(),
        ]);

        // Спам не тревожит владельца и не попадает в воронку.
        if ($isSpam) {
            return $lead;
        }

        $this->bus->dispatch(new SendLeadNotifications($lead->id));

        if ($this->tenderRadar->isEnabled()) {
            $this->bus->dispatch(new ExportLeadToTenderRadar($lead->id));
        }

        return $lead;
    }
}
