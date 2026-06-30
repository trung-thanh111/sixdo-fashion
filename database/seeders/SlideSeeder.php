<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Slide;

class SlideSeeder extends Seeder
{
    public function run(): void
    {
        Slide::updateOrCreate(
            ['keyword' => 'main-slide'],
            [
                'name' => 'Main Slide Banner',
                'description' => 'Homepage main slide carousel',
                'publish' => 2,
                'setting' => [
                    'autoplay' => 'accept',
                    'delay' => '5000',
                    'arrow' => 'accept',
                    'navigate' => 'dots',
                ],
                'item' => [
                    '1' => [
                        [
                            'image' => '/frontend/resources/img/cover-in-her-1782438472.webp',
                            'name' => 'Sixdo Banner 1',
                            'description' => '/frontend/resources/img/app-in-her-1782438377.webp',
                            'canonical' => 'https://sixdo.vn/',
                            'alt' => 'Sixdo Banner 1',
                            'window' => '',
                        ],
                        [
                            'image' => '/frontend/resources/img/cover-city-1781749700.webp',
                            'name' => 'Sixdo Banner 2',
                            'description' => '/frontend/resources/img/app-1781749714.webp',
                            'canonical' => 'https://sixdo.vn/',
                            'alt' => 'Sixdo Banner 2',
                            'window' => '',
                        ],
                        [
                            'image' => '/frontend/resources/img/cover-folded-1781143902.webp',
                            'name' => 'Sixdo Banner 3',
                            'description' => '/frontend/resources/img/app-f-1781143808.webp',
                            'canonical' => 'https://sixdo.vn/',
                            'alt' => 'Sixdo Banner 3',
                            'window' => '',
                        ],
                        [
                            'image' => '/frontend/resources/img/cover_le_jardin-1780536909.webp',
                            'name' => 'Sixdo Banner 4',
                            'description' => '/frontend/resources/img/app_tơ-1780536934.webp',
                            'canonical' => 'https://sixdo.vn/',
                            'alt' => 'Sixdo Banner 4',
                            'window' => '',
                        ],
                    ]
                ]
            ]
        );

        Slide::updateOrCreate(
            ['keyword' => 'banner-page'],
            [
                'name' => 'Banner Page Catalogue',
                'description' => 'Banner for product catalogue pages',
                'publish' => 2,
                'setting' => [
                    'autoplay' => 'accept',
                    'delay' => '5000',
                    'arrow' => 'accept',
                    'navigate' => 'dots',
                ],
                'item' => [
                    '1' => [
                        [
                            'image' => '/frontend/resources/img/cover-in-her-1782438472.webp',
                            'name' => 'Catalogue Banner 1',
                            'description' => '',
                            'canonical' => 'javascript:void(0)',
                            'alt' => 'Catalogue Banner 1',
                            'window' => '',
                        ]
                    ]
                ]
            ]
        );

        Slide::updateOrCreate(
            ['keyword' => 'banner-he-thong-cua-hang'],
            [
                'name' => 'Banner Hệ thống cửa hàng',
                'description' => 'Banner for store system page',
                'publish' => 2,
                'setting' => [
                    'autoplay' => 'accept',
                    'delay' => '5000',
                    'arrow' => 'accept',
                    'navigate' => 'dots',
                ],
                'item' => [
                    '1' => [
                        [
                            'image' => '/frontend/resources/img/cover-in-her-1782438472.webp',
                            'name' => 'Store Banner 1',
                            'description' => '',
                            'canonical' => 'javascript:void(0)',
                            'alt' => 'Store Banner 1',
                            'window' => '',
                        ]
                    ]
                ]
            ]
        );

        Slide::updateOrCreate(
            ['keyword' => 'banner-lien-he'],
            [
                'name' => 'Banner Liên hệ',
                'description' => 'Banner for contact page',
                'publish' => 2,
                'setting' => [
                    'autoplay' => 'accept',
                    'delay' => '5000',
                    'arrow' => 'accept',
                    'navigate' => 'dots',
                ],
                'item' => [
                    '1' => [
                        [
                            'image' => '/frontend/resources/img/cover-in-her-1782438472.webp',
                            'name' => 'Contact Banner 1',
                            'description' => '',
                            'canonical' => 'javascript:void(0)',
                            'alt' => 'Contact Banner 1',
                            'window' => '',
                        ]
                    ]
                ]
            ]
        );
    }
}

