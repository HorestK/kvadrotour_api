<?php
return [
    [
        'category' => 'prepared_tour',
        'difficulty' => 'easy',
        'name' => 'Лесная прогулка и панорамы',
        'description' => 'Идеально подходит для новичков, семейных заездов и тех, кто впервые садится за руль квадроцикла.',
        'distance' => '15',
        'duration' => '2',
        'price_per_hour' => '2000',
        'age_limit' => '6',
        'attributes' => [
            ['name' => 'Покрытие', 'value' => 'открытые луга без глубокой колеи'],
            ['name' => 'Особенности рельефа', 'value' => 'плавные повороты, пологие подъемы и спуски'],
            ['name' => 'Точки интереса', 'value' => 'выезд на обзорную площадку у высокого берега реки или озера'],
        ],
        'photos' => [
            ['path' => 'routes/forest_walk_main.jpg', 'is_main' => true],
            ['path' => 'routes/forest_walk_1.webp', 'is_main' => false],
            ['path' => 'routes/forest_walk_2.jpg', 'is_main' => false],
        ],
    ],
    [
        'category' => 'prepared_tour',
        'difficulty' => 'medium',
        'name' => 'Тропами старых просек',
        'description' => 'Вариант для тех, кто уже уверенно держит руль и хочет добавить драйва, грязи и работы с балансом тела.',
        'distance' => '40',
        'duration' => '4',
        'price_per_hour' => '2500',
        'age_limit' => '18',
        'attributes' => [
            ['name' => 'Покрытие', 'value' => 'лесовозные дороги с глубокой колеей'],
            ['name' => 'Особенности рельефа', 'value' => 'участки с вязкой грязью, где нужно активно работать газом и подключать полный привод'],
            ['name' => 'Точки интереса', 'value' => 'заброшенный песчаный карьер, где можно потренировать езду по склонам'],
        ],
        'photos' => [
            ['path' => 'routes/dirt_road_main.jpg', 'is_main' => true],
            ['path' => 'routes/dirt_road_1.jpg', 'is_main' => false],
            ['path' => 'routes/dirt_road_2.jpg', 'is_main' => false],
        ],
    ],
    [
        'category' => 'prepared_tour',
        'difficulty' => 'hard',
        'name' => 'Болотный экстрим и триал',
        'description' => 'Маршрут для опытных райдеров, готовых к серьезному бездорожью, командной работе и физическим нагрузкам.',
        'distance' => '30',
        'duration' => '4',
        'price_per_hour' => '3000',
        'age_limit' => '18',
        'attributes' => [
            ['name' => 'Покрытие', 'value' => 'заболоченные низины, торфяники'],
            ['name' => 'Особенности рельефа', 'value' => 'длинные грязевые ванны, где квадроцикл садится на защиту днища'],
            ['name' => 'Точки интереса', 'value' => 'преодоление сложных естественных препятствий на время или точность'],
        ],
        'photos' => [
            ['path' => 'routes/swamp_track_main.jpg', 'is_main' => true],
            ['path' => 'routes/swamp_track_1.jpg', 'is_main' => false],
            ['path' => 'routes/swamp_track_2.jpg', 'is_main' => false],
        ],
    ],
];
