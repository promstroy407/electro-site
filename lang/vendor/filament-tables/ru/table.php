<?php

declare(strict_types=1);

// Недостающие в русском переводе Filament 5.11 подписи таблиц.
return [
    'columns' => [
        'icon' => [
            'boolean' => [
                'true' => 'Да',
                'false' => 'Нет',
            ],
        ],
    ],
    'loading' => 'Загрузка…',
    'reordering' => [
        'moved' => '«:label» перемещено на место :position из :count.',
    ],
    'result_count' => '{0} Нет записей|[1,*] Записей: :count',
];
