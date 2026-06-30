<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuCatalogue;
use Illuminate\Support\Facades\DB;
use App\Classes\Nestedsetbie;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Clean existing menus for main-menu (id=1) and footer-menu (id=2)
        $catalogueIds = [1, 2];
        
        // Retrieve menu IDs to detach language relations first
        $menuIds = Menu::whereIn('menu_catalogue_id', $catalogueIds)->pluck('id')->toArray();
        
        DB::table('menu_language')->whereIn('menu_id', $menuIds)->delete();
        Menu::whereIn('menu_catalogue_id', $catalogueIds)->forceDelete();

        // 2. Seed main-menu (id=1)
        $mainMenuItems = [
            ['name' => 'NEW ARRIVALS', 'canonical' => 'thoi-trang-nu-p20', 'order' => 6],
            ['name' => 'SIXDO Online', 'canonical' => 'sixdo-sale-p36', 'order' => 5],
            ['name' => 'ĐỒNG PHỤC', 'canonical' => 'dong-phuc-new', 'order' => 4],
            ['name' => 'PHỤ KIỆN', 'canonical' => 'phu-kien-p27', 'order' => 3],
            ['name' => 'BỘ SƯU TẬP', 'canonical' => 'bo-suu-tap', 'order' => 2],
            ['name' => 'TRÌNH DIỄN THỜI TRANG', 'canonical' => 'fashion-show', 'order' => 1],
        ];

        foreach ($mainMenuItems as $item) {
            $menu = Menu::create([
                'menu_catalogue_id' => 1,
                'parent_id' => 0,
                'order' => $item['order'],
                'publish' => 2,
                'user_id' => 1,
            ]);

            $menu->languages()->attach(1, [
                'name' => $item['name'],
                'canonical' => $item['canonical'],
            ]);
        }

        // 3. Seed footer-menu (id=2)
        // Section 1: SẢN PHẨM
        $footerSection1 = Menu::create([
            'menu_catalogue_id' => 2,
            'parent_id' => 0,
            'order' => 2,
            'publish' => 2,
            'user_id' => 1,
        ]);
        $footerSection1->languages()->attach(1, [
            'name' => 'SẢN PHẨM',
            'canonical' => '#',
        ]);

        $section1Items = [
            ['name' => 'SẢN PHẨM MỚI', 'canonical' => 'thoi-trang-nu-p20', 'order' => 5],
            ['name' => 'SẢN PHẨM GIẢM GIÁ', 'canonical' => 'sixdo-sale-p36', 'order' => 4],
            ['name' => 'PHỤ KIỆN', 'canonical' => 'phu-kien-p27', 'order' => 3],
            ['name' => 'BỘ SƯU TẬP', 'canonical' => 'bo-suu-tap', 'order' => 2],
            ['name' => 'TRÌNH DIỄN THỜI TRANG', 'canonical' => 'fashion-show', 'order' => 1],
        ];

        foreach ($section1Items as $item) {
            $child = Menu::create([
                'menu_catalogue_id' => 2,
                'parent_id' => $footerSection1->id,
                'order' => $item['order'],
                'publish' => 2,
                'user_id' => 1,
            ]);
            $child->languages()->attach(1, [
                'name' => $item['name'],
                'canonical' => $item['canonical'],
            ]);
        }

        // Section 2: THÔNG TIN
        $footerSection2 = Menu::create([
            'menu_catalogue_id' => 2,
            'parent_id' => 0,
            'order' => 1,
            'publish' => 2,
            'user_id' => 1,
        ]);
        $footerSection2->languages()->attach(1, [
            'name' => 'THÔNG TIN',
            'canonical' => '#',
        ]);

        $section2Items = [
            ['name' => 'CHÍNH SÁCH MUA SẮM', 'canonical' => 'chinh-sach-sixdo-n385', 'order' => 6],
            ['name' => 'CÂU CHUYỆN THƯƠNG HIỆU', 'canonical' => 'cau-chuyen-thuong-hieu-st31', 'order' => 5],
            ['name' => 'HỆ THỐNG CỬA HÀNG', 'canonical' => 'he-thong-cua-hang', 'order' => 4],
            ['name' => 'TIN TỨC SIXDO', 'canonical' => 'tin-tuc', 'order' => 3],
            ['name' => 'TUYỂN DỤNG', 'canonical' => 'tuyen-dung', 'order' => 2],
            ['name' => 'LIÊN HỆ', 'canonical' => 'lien-he', 'order' => 1],
        ];

        foreach ($section2Items as $item) {
            $child = Menu::create([
                'menu_catalogue_id' => 2,
                'parent_id' => $footerSection2->id,
                'order' => $item['order'],
                'publish' => 2,
                'user_id' => 1,
            ]);
            $child->languages()->attach(1, [
                'name' => $item['name'],
                'canonical' => $item['canonical'],
            ]);
        }

        // 4. Rebuild nested set for Menu (language_id = 1)
        $nestedset = new Nestedsetbie([
            'table' => 'menus',
            'foreignkey' => 'menu_id',
            'isMenu' => TRUE,
            'language_id' => 1,
        ]);
        $nestedset->Get('level ASC, order ASC');
        $nestedset->Recursive(0, $nestedset->Set());
        $nestedset->Action();
    }
}
