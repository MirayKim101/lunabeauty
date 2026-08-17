<?php

use Illuminate\Support\Facades\Auth;

return [
    'name' => 'Рабочее время',
    'sort' => 5,
    'data' => [
        'monday' => [
            'name' => 'Понедельник-пятница',
            'placeholder' => 'Понедельник-пятница',
            'rules' => 'string|max:250|nullable',
        ],
        'sunday' => [
            'name' => 'Суббота-воскресенье',
            'placeholder' => 'воскресенье',
            'rules' => 'string|max:250|nullable',
        ],
    ]
];
