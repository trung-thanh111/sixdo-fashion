<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSeeder extends Seeder
{
    public function run(): void
    {
        $systemData = [
            'homepage_logo' => '/frontend/resources/img/logo.svg',
            'homepage_copyright' => '©2020 Sixdo.vn',
            'contact_hotline' => '1800 6650',
            'contact_email' => 'cskh@sixdo.vn',
            'social_facebook' => 'https://www.facebook.com/sixdo.vn',
            'social_instagram' => 'https://www.instagram.com/sixdovn',
            'social_youtube' => 'https://www.youtube.com/@SIXDO',
            'social_tiktok' => 'https://www.tiktok.com/@sixdo.fashion?lang=vi-VN',
            'social_shopee' => 'https://sixdo.vn/',
            'social_lazada' => 'https://www.lazada.vn/shop/sixdo1629983591/',
            'homepage_perks' => json_encode([
                [
                    'title' => '6 NGÀY ĐỔI SẢN PHẨM',
                    'desc' => 'Đổi sản phẩm trong 6 ngày',
                    'icon' => '/frontend/resources/img/limited-time2x-1624335793.png',
                    'link' => 'https://sixdo.vn/'
                ],
                [
                    'title' => 'Hotline 1800 6650',
                    'desc' => 'Hành Chính 8h00 - 17h00, T2 - CN',
                    'icon' => '/frontend/resources/img/group-242x-1624335840.png',
                    'link' => 'tel:18006650'
                ],
                [
                    'title' => 'HỆ THỐNG CỬA HÀNG',
                    'desc' => '80 cửa hàng trên toàn hệ thống',
                    'icon' => '/frontend/resources/img/group-262x-1624335863.png',
                    'link' => 'https://sixdo.vn/'
                ],
                [
                    'title' => 'VẬN CHUYỂN',
                    'desc' => 'Đồng giá 25K toàn quốc',
                    'icon' => '/frontend/resources/img/path-833-1623718758-1624336147.png',
                    'link' => 'https://sixdo.vn/'
                ]
            ]),
            'perks_title_1' => '6 NGÀY ĐỔI SẢN PHẨM',
            'perks_desc_1' => 'Đổi sản phẩm trong 6 ngày',
            'perks_icon_1' => '/frontend/resources/img/limited-time2x-1624335793.png',
            'perks_link_1' => 'https://sixdo.vn/',

            'perks_title_2' => 'Hotline 1800 6650',
            'perks_desc_2' => 'Hành Chính 8h00 - 17h00, T2 - CN',
            'perks_icon_2' => '/frontend/resources/img/group-242x-1624335840.png',
            'perks_link_2' => 'tel:18006650',

            'perks_title_3' => 'HỆ THỐNG CỬA HÀNG',
            'perks_desc_3' => '80 cửa hàng trên toàn hệ thống',
            'perks_icon_3' => '/frontend/resources/img/group-262x-1624335863.png',
            'perks_link_3' => 'https://sixdo.vn/',

            'perks_title_4' => 'VẬN CHUYỂN',
            'perks_desc_4' => 'Đồng giá 25K toàn quốc',
            'perks_icon_4' => '/frontend/resources/img/path-833-1623718758-1624336147.png',
            'perks_link_4' => 'https://sixdo.vn/',
        ];

        foreach ($systemData as $key => $val) {
            DB::table('systems')->updateOrInsert(
                ['keyword' => $key, 'language_id' => 1],
                ['content' => $val, 'user_id' => 1]
            );
        }
    }
}
