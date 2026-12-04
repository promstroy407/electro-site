<?php

declare(strict_types=1);

// Подписи, которых нет в русском переводе Filament 5.11: без них в админке
// видны технические ключи (filament-panels::layout...). Остальные строки
// берутся из пакета — Laravel сливает этот файл с переводом пакета.
return [
    'actions' => [
        'theme_switcher' => [
            'label' => 'Тема оформления',
        ],
    ],
    'navigation' => [
        'label' => 'Навигация',
    ],
    'skip_to_content' => [
        'label' => 'Перейти к содержимому',
    ],
    'topbar' => [
        'label' => 'Верхняя панель',
    ],
];
