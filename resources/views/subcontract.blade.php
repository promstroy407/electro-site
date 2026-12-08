@php
    /** @var \Illuminate\Support\Collection<int, \App\Models\Service> $directions */
    /** @var \App\Support\SiteInfo $site */
    // Только то, что бригада делает сама. Пожарную сигнализацию сюда не
    // пишем: на неё нужна лицензия МЧС, а её нет (решение владельца 17.11).
    $works = [
        ['Силовые сети и щиты', 'ВРУ и распределительные щиты, силовые линии к оборудованию, шкафы управления.'],
        ['Освещение', 'Внутреннее и наружное освещение, аварийное освещение по проекту.'],
        ['Кабельные трассы', 'Лотки, короба, трубы, прокладка и маркировка кабеля.'],
        ['Высоковольтные линии', 'Кабельные линии 6–10 кВ, подключение к сетям.'],
        ['Заземление и молниезащита', 'Контуры заземления, уравнивание потенциалов, молниезащита зданий.'],
        ['Слаботочные системы', 'СКС и локальные сети, видеонаблюдение, СКУД, охранная сигнализация.'],
    ];
    $steps = [
        ['Проект или ТЗ', 'Присылаете проект, ведомость объёмов или техзадание и график работ на объекте.'],
        ['Смета', 'Считаем работы по вашим объёмам. Если нужно — выезжаем на объект до расчёта.'],
        ['Договор', 'Фиксируем объём, стоимость, сроки и порядок оплаты.'],
        ['Монтаж', 'Бригада работает по вашему графику и на связи с вашим прорабом.'],
        ['Сдача участка', 'Проверяем линии, маркируем, передаём схемы и исполнительную документацию.'],
    ];
    // 04.12.2026: преимущества и вопросы больше не повторяют друг друга.
    $perks = [
        ['До 30 монтажников на объекте', 'Выходим своими людьми и добавляем монтажников, если график уплотняется.'],
        ['Крупные объекты — не впервые', 'Автоматика в Новом Уренгое от кабельных трасс до подключения приборов, работы в действующих школах и больнице.'],
        ['Силовая и слаботочка — одна бригада', 'Не нужно сводить двух подрядчиков: трассы для питания и для сетей ведём по одной схеме.'],
        ['Едем туда, где объект', 'База — '.$site->city.', работаем по всей России.'],
    ];
    $faq = [
        ['Работаете с материалом генподрядчика?', 'Да. Если удобнее, закупим материал сами — по согласованию и с чеками.'],
        ['Что нужно для расчёта?', 'Проект или ведомость объёмов, адрес и сроки. Проекта нет — опишите задачу, уточним на осмотре.'],
        ['Как с дорогой и жильём для бригады?', 'Обсуждаем при расчёте, под конкретный объект и сроки.'],
        ['Как оплачивать?', 'Наличными или по счёту. Порядок оплаты записываем в договор.'],
        ['Какие документы передаёте при сдаче?', 'Схемы и исполнительную документацию по нашему участку. Линии и щиты промаркированы.'],
    ];
    $reviewsUrl = 'https://yandex.ru/maps/org/206971941014/reviews/';
@endphp
@inject('structured', \App\Services\StructuredData::class)
@push('structured-data')
    <x-json-ld :data="$structured->breadcrumbs([['Главная', route('home')], ['Субподряд', route('subcontract')]])" />
    <x-json-ld :data="$structured->faq($faq)" />
@endpush
<x-layouts.site
    title="Субподряд на электромонтаж и слаботочные системы"
    active="subcontract"
    :description="'Берём на субподряд электромонтаж и слаботочные системы: работаем по проекту и графику генподрядчика, до 30 монтажников на объекте, сдача с исполнительной документацией. '.$site->city.', выезд по всей России.'"
>
    <section class="band band--dark photo-head">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Для генподрядчиков и застройщиков</span>
                <h1 class="h2">Субподряд на электромонтаж и слаботочные системы</h1>
                <p class="lead">Возьмём на себя электрику и слаботочку на вашем объекте — от лотков до подключения щитов. Работаем по вашему проекту и графику, участок сдаём с исполнительной документацией.</p>
            </div>
            <div class="hero__actions">
                <a class="btn btn--accent" href="#zayavka">Отправить проект на расчёт</a>
                <a class="btn btn--ghost" href="{{ route('gallery') }}">Наши объекты</a>
            </div>
        </div>
    </section>

    <section class="band band--paper" id="raboty">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Работы</span>
                <h2 class="h2">Что берём на субподряд</h2>
            </div>
            <div class="perks perks--three">
                @foreach ($works as [$workTitle, $workText])
                    <div class="perk"><h3>{{ $workTitle }}</h3><p>{{ $workText }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="band band--dark" id="etapy">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Этапы</span>
                <h2 class="h2">Как работаем с генподрядчиком</h2>
            </div>
            <x-steps :steps="$steps" />
        </div>
    </section>

    <section class="band band--paper" id="pochemu">
        <div class="wrap">
            <div class="section-head">
                <span class="eyebrow">Условия</span>
                <h2 class="h2">Почему с нами удобно</h2>
            </div>
            <div class="perks perks--four">
                @foreach ($perks as [$perkTitle, $perkText])
                    <div class="perk"><h3>{{ $perkTitle }}</h3><p>{{ $perkText }}</p></div>
                @endforeach
            </div>
            <blockquote class="quote">
                <p>«Отличная компания, брали в субподряд, сделали очень быстро и качественно»</p>
                <footer>СК М ГРУПП, <a href="{{ $reviewsUrl }}" target="_blank" rel="noopener">отзыв на Яндекс Картах</a>, ноябрь 2026</footer>
            </blockquote>
        </div>
    </section>

    <section class="band band--white" id="voprosy">
        <div class="wrap">
            <div class="section-head"><span class="eyebrow">Вопросы</span><h2 class="h2">Частые вопросы генподрядчиков</h2></div>
            <x-faq :items="$faq" />
        </div>
    </section>

    <section class="band band--dark" id="kontakty">
        <div class="wrap contact">
            <div>
                <span class="eyebrow">Расчёт</span>
                <h2 class="h2">Пришлите проект на расчёт</h2>
                <p class="lead">Пришлите проект или ведомость на почту, или опишите объект в форме. Перезвоним, уточним объёмы и сроки и пришлём смету.</p>
                <div class="contact__list">
                    @if ($site->phone !== '')
                        <div class="contact__item"><small>Телефон</small><a href="tel:{{ $site->phoneHref() }}">{{ $site->phone }}</a></div>
                    @endif
                    @if ($site->email !== '')
                        <div class="contact__item"><small>Почта для проектов</small><a href="mailto:{{ $site->email }}">{{ $site->email }}</a></div>
                    @endif
                </div>
            </div>
            <x-lead-form :directions="$directions" title="Заявка на субподряд" />
        </div>
    </section>
</x-layouts.site>
