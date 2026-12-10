<?php

declare(strict_types=1);

return [
    'brand' => 'ESTHETIC',
    'demoLabel' => 'Неофіційний демонстраційний концепт',
    'seo' => [
        'title' => 'ESTHETIC — барбершоп у Рівному | Демоконцепт',
        'description' => 'Демонстраційний сайт ESTHETIC у Рівному. Чоловічі стрижки, оформлення бороди, контакти та онлайн-запис через EasyWeek.',
        'indexable' => false,
        'canonical' => null,
    ],
    'booking' => [
        'url' => 'https://widget.easyweek.com.ua/barbershop-esthetic',
        'label' => 'Запис через EasyWeek',
        'onlineLabel' => 'Онлайн-запис',
        'provider' => 'EasyWeek',
    ],
    'navigation' => [
        'about' => 'Про нас',
        'services' => 'Послуги',
        'team' => 'Майстри',
        'gallery' => 'Галерея',
        'reviews' => 'Відгуки',
        'contacts' => 'Контакти',
    ],
    'hero' => [
        'location' => 'Барбершоп / Рівне',
        'headline' => 'Стрижки з',
        'headlineEmphasis' => 'характером.',
        'description' => 'Чоловічі стрижки, оформлення бороди й уважність до деталей.',
        'image' => [
            'src' => 'assets/images/hero-960.webp',
            'fullSrc' => 'assets/images/hero-1536.webp',
            'sources' => [
                640 => 'assets/images/hero-640.webp',
                960 => 'assets/images/hero-960.webp',
                1536 => 'assets/images/hero-1536.webp',
            ],
            'width' => 1536,
            'height' => 1024,
            'alt' => 'Барбер укладає волосся клієнта.',
            'caption' => 'Ілюстративне фото',
        ],
    ],
    'about' => [
        'label' => 'Про барбершоп',
        'title' => 'Увага до форми.',
        'description' => 'Вдала стрижка пасує до рис обличчя, працює з природним ростом волосся й легко вкладається вдома. З цього починається розмова з майстром.',
        'image' => [
            'src' => 'assets/images/interior-960.webp',
            'sources' => [
                640 => 'assets/images/interior-640.webp',
                960 => 'assets/images/interior-960.webp',
                1536 => 'assets/images/interior-1536.webp',
            ],
            'width' => 1536,
            'height' => 1024,
            'alt' => 'Барберські крісла біля дзеркал.',
            'caption' => 'Ілюстрація інтер’єру',
        ],
    ],
    'services' => [
        'title' => 'Послуги та ціни',
        'note' => 'Демонстраційний прайс.',
        'items' => [
            ['name' => 'Чоловіча стрижка', 'description' => 'Підбір форми, стрижка й укладання', 'price' => 550],
            ['name' => 'Оформлення бороди', 'description' => 'Корекція довжини та контурів', 'price' => 350],
            ['name' => 'Стрижка + борода', 'description' => 'Стрижка волосся й оформлення бороди за один візит', 'price' => 800],
            ['name' => 'Стрижка машинкою', 'description' => 'Коротка форма з рівномірною довжиною', 'price' => 400],
        ],
    ],
    'team' => [
        'title' => 'Майстри',
        'note' => 'Приклади оформлення профілів із вигаданими портретами.',
        'items' => [
            [
                'title' => 'Барбер',
                'detail' => 'Класичні та текстурні стрижки',
                'image' => ['src' => 'assets/images/barber-portrait-1.webp', 'width' => 768, 'height' => 1024, 'alt' => ''],
            ],
            [
                'title' => 'Барбер',
                'detail' => 'Короткі стрижки й оформлення бороди',
                'image' => ['src' => 'assets/images/barber-portrait-2.webp', 'width' => 768, 'height' => 1024, 'alt' => ''],
            ],
        ],
    ],
    'gallery' => [
        'title' => 'Галерея робіт',
        'note' => 'Ілюстративні приклади стилів.',
        'items' => [
            [
                'title' => 'Текстурний кроп',
                'image' => [
                    'src' => 'assets/images/textured-crop.webp',
                    'width' => 724,
                    'height' => 724,
                    'alt' => 'Коротка текстурна стрижка з прямою чілкою.',
                ],
            ],
            [
                'title' => 'Класичний проділ',
                'image' => [
                    'src' => 'assets/images/side-part.webp',
                    'width' => 724,
                    'height' => 724,
                    'alt' => 'Волосся з бічним проділом та плавним переходом на скроні.',
                ],
            ],
            [
                'title' => 'Фейд і борода',
                'image' => [
                    'src' => 'assets/images/beard-fade.webp',
                    'width' => 724,
                    'height' => 724,
                    'alt' => 'Профіль із коротким фейдом та окресленою бородою.',
                ],
            ],
        ],
    ],
    'reviews' => [
        'title' => 'Відгуки',
        'description' => 'Досвід відвідувачів ESTHETIC у Рівному.',
        'linkLabel' => 'Читати відгуки на ТОП20',
        'url' => 'https://top20.ua/rv/sport-krasota/barbershopyi-i-parikmaherskie/barbershop-estetika.html',
    ],
    'contacts' => [
        'address' => 'вул. Директорії, 4',
        'city' => 'Рівне, 33000',
        'hoursDays' => 'Понеділок — неділя',
        'hoursTime' => '10:00–20:00',
        'phone' => '+380 98 773 38 96',
        'phoneLink' => 'tel:+380987733896',
        'mapUrl' => 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode('вулиця Директорії 4, Рівне, Україна'),
    ],
];
