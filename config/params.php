<?php

return [
    // SMS. Требуемые параметры для тестового использования
    'smspilot' => [
        'enabled' => true,
        'apiUrl'  => 'https://smspilot.ru/api.php',
        'apikey'  => 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ',
        'from'    => 'INFORM',
        'testPhone'     => '79081234567',
        'testText'          => 'проверка',
        'lang'              => 'ru',
    ],
    // Годы для отчёта ТОП-10 авторов
    'yearOfSearching' => [
        'minYear' => 1500,
        'maxYear' => (int)date('Y'),
    ],
];