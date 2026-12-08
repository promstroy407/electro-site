<?php

declare(strict_types=1);

// Недостающие в русском переводе Filament 5.11 подписи выпадающего списка
// и загрузки файлов.
return [
    'file_upload' => [
        'placeholder' => 'Файлы не загружены',
        'actions' => [
            'download' => [
                'label' => 'Скачать',
            ],
            'open' => [
                'label' => 'Открыть в новой вкладке',
            ],
        ],
    ],
    'select' => [
        'actions' => [
            'clear' => [
                'label' => 'Очистить выбор',
            ],
            'remove_option' => [
                'label' => 'Убрать «:label»',
            ],
        ],
        'error_message' => 'Не удалось загрузить варианты. Попробуйте ещё раз.',
        'required_description' => 'Выберите вариант.',
        'search_label' => 'Поиск',
    ],
];
