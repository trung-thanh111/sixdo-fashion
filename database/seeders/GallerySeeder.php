<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Gallery;
use App\Models\GalleryCatalogue;
use App\Models\Router;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        // 1. Truncate existing gallery tables
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('gallery_catalogues')->truncate();
        DB::table('gallery_catalogue_language')->truncate();
        DB::table('galleries')->truncate();
        DB::table('gallery_language')->truncate();
        DB::table('gallery_catalogue_gallery')->truncate();
        DB::table('routers')->where('controllers', 'like', '%Gallery%')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Read raw html files from Downloads folder
        $galleryHtmlPath = 'C:\\Users\\ASUS\\Downloads\\SIXDO FASHION Gallary.html';
        $showHtmlPath = 'C:\\Users\\ASUS\\Downloads\\spring-summer-2025-fsc20.htm';

        if (!file_exists($galleryHtmlPath)) {
            $galleryHtmlPath = base_path('public/userfiles/image/gallery/SIXDO FASHION Gallary.html');
        }
        if (!file_exists($showHtmlPath)) {
            $showHtmlPath = base_path('public/userfiles/image/gallery/spring-summer-2025-fsc20.htm');
        }

        $galleryHtml = file_exists($galleryHtmlPath) ? file_get_contents($galleryHtmlPath) : '';
        $showHtml = file_exists($showHtmlPath) ? file_get_contents($showHtmlPath) : '';

        // 3. Parse "Bộ sưu tập" items from SIXDO FASHION Gallary.html
        $collections = [];
        if (!empty($galleryHtml)) {
            // Regex match the gallery items
            // <a href="https://sixdo.vn/the-folded-line-cld99" title="THE FOLDED LINE" class="c-image">
            //     <img src="./SIXDO FASHION Gallary_files/app-f_1781258111.jpg" ...>
            preg_match_all('/<a\s+href="https:\/\/sixdo\.vn\/([^"]+)"\s+title="([^"]+)"\s+class="c-image">[^<]*<img\s+src="([^"]+)"/i', $galleryHtml, $matches, PREG_SET_ORDER);
            
            foreach ($matches as $match) {
                $canonical = $match[1];
                $title = $match[2];
                // Replace the local files path to public directory asset path
                $img = str_replace('./SIXDO FASHION Gallary_files/', 'userfiles/image/gallery/SIXDO FASHION Gallary_files/', $match[3]);
                
                $collections[] = [
                    'title' => $title,
                    'canonical' => $canonical,
                    'image' => $img
                ];
            }
        }

        // Fallback collections if file couldn't be parsed
        if (empty($collections)) {
            $fallbackNames = [
                'THE FOLDED LINE', 'LE JARDIN DE SOIE', 'DOUCE LAVANDE', 'COSTA SETA',
                'FOLDED DREAMS', 'CHIC AND CASUAL', 'ON THE MOVE', 'BORN IN THE SUN', 'HORTENSIA'
            ];
            foreach ($fallbackNames as $idx => $name) {
                $slug = Str::slug($name);
                $collections[] = [
                    'title' => $name,
                    'canonical' => $slug . '-cld' . (99 - $idx),
                    'image' => 'userfiles/image/gallery/SIXDO FASHION Gallary_files/app-f_1781258111.jpg'
                ];
            }
        }

        // 4. Parse runway images from spring-summer-2025-fsc20.htm
        $runwayImages = [];
        if (!empty($showHtml)) {
            // Match all images like ./spring-summer-2025-fsc20_files/0150SIXDO MIA FOTO KIENGCAN .jpeg
            preg_match_all('/src="(\.\/spring-summer-2025-fsc20_files\/[^"]+)"/i', $showHtml, $matchesImg);
            if (!empty($matchesImg[1])) {
                foreach ($matchesImg[1] as $imgSrc) {
                    $runwayImages[] = str_replace('./spring-summer-2025-fsc20_files/', 'userfiles/image/gallery/spring-summer-2025-fsc20_files/', $imgSrc);
                }
            }
        }

        // Clean image list and unique
        $runwayImages = array_values(array_unique(array_filter($runwayImages)));

        if (empty($runwayImages)) {
            // Fallback runway images using some placeholder/SIXDO images
            for ($i = 1; $i <= 20; $i++) {
                $runwayImages[] = 'userfiles/image/gallery/SIXDO FASHION Gallary_files/app-f_1781258111.jpg';
            }
        }

        // 5. Create 3 Catalogues
        // Catalogue 1: Bộ sưu tập
        $catBST = GalleryCatalogue::create([
            'parent_id' => 0,
            'lft' => 1,
            'rgt' => 2,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
            'order' => 10,
        ]);
        $catBST->languages()->attach(1, [
            'name' => 'Bộ sưu tập',
            'canonical' => 'bo-suu-tap',
            'meta_title' => 'Bộ sưu tập',
            'meta_description' => 'Bộ sưu tập thời trang SIXDO mới nhất',
        ]);
        Router::create([
            'canonical' => 'bo-suu-tap',
            'module_id' => $catBST->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\GalleryCatalogueController',
        ]);

        // Catalogue 2: Trình diễn thời trang
        $catShow = GalleryCatalogue::create([
            'parent_id' => 0,
            'lft' => 3,
            'rgt' => 4,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
            'order' => 9,
        ]);
        $catShow->languages()->attach(1, [
            'name' => 'Trình diễn thời trang',
            'canonical' => 'fashion-show',
            'meta_title' => 'Trình diễn thời trang',
            'meta_description' => 'Các buổi trình diễn thời trang SIXDO Show đẳng cấp',
        ]);
        Router::create([
            'canonical' => 'fashion-show',
            'module_id' => $catShow->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\GalleryCatalogueController',
        ]);

        // Catalogue 3: Instagram
        $catInsta = GalleryCatalogue::create([
            'parent_id' => 0,
            'lft' => 5,
            'rgt' => 6,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
            'order' => 8,
        ]);
        $catInsta->languages()->attach(1, [
            'name' => 'Instagram',
            'canonical' => 'instagram',
            'meta_title' => 'Instagram',
            'meta_description' => 'Khoảnh khắc thời trang SIXDO trên Instagram',
        ]);
        Router::create([
            'canonical' => 'instagram',
            'module_id' => $catInsta->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\GalleryCatalogueController',
        ]);

        // 6. Seed Galleries under "Bộ sưu tập"
        // We will seed the 18 collections parsed from SIXDO FASHION Gallary.html
        // And distribute the runway images across them as their detail albums!
        $runwayCount = count($runwayImages);
        $chunkSize = ceil($runwayCount / count($collections));
        if ($chunkSize < 4) $chunkSize = 4;

        foreach ($collections as $idx => $col) {
            // Slice runway images for this gallery album
            $albumSlice = array_slice($runwayImages, ($idx * $chunkSize) % $runwayCount, $chunkSize);
            
            $gallery = Gallery::create([
                'gallery_catalogue_id' => $catBST->id,
                'image' => $col['image'],
                'album' => json_encode($albumSlice),
                'publish' => 2,
                'order' => 100 - $idx,
                'user_id' => 1,
            ]);

            $gallery->languages()->attach(1, [
                'name' => $col['title'],
                'canonical' => $col['canonical'],
                'meta_title' => $col['title'],
                'description' => 'Bộ sưu tập ' . $col['title'] . ' chất lượng cao từ SIXDO FASHION.',
                'content' => 'Chiêm ngưỡng trọn vẹn những thiết kế tinh tế trong bộ sưu tập ' . $col['title'] . ' thuộc thương hiệu SIXDO.',
            ]);

            DB::table('gallery_catalogue_gallery')->insert([
                'gallery_catalogue_id' => $catBST->id,
                'gallery_id' => $gallery->id,
            ]);

            Router::create([
                'canonical' => $col['canonical'],
                'module_id' => $gallery->id,
                'language_id' => 1,
                'controllers' => 'App\Http\Controllers\Frontend\GalleryController',
            ]);
        }

        // 7. Seed Galleries under "Trình diễn thời trang"
        // Let's create a main runway gallery using the content of spring-summer-2025-fsc20.htm
        $showDesc = '79 thiết kế xuất hiện trên sàn runway ven sông và hàng trăm khoảnh khắc thăng hoa giữa không gian đẳng cấp của Mia Saigon Luxury Boutique Hotel.';
        $showContent = 'Lần này, NTK Đỗ Mạnh Cường tập trung khai thác chất liệu linen cao cấp kết hợp cùng ren và cotton mang đến những thiết kế nhẹ tênh như gió hạ đầu mùa, vừa thanh thoát vừa sâu sắc.';

        $showGalleries = [
            [
                'name' => "SIXDO Fashion Show SS'25",
                'canonical' => 'spring-summer-2025-fsc20',
                'image' => $runwayImages[0] ?? 'userfiles/image/gallery/SIXDO FASHION Gallary_files/app-f_1781258111.jpg',
                'album' => $runwayImages, // All runway images
                'description' => $showDesc,
                'content' => $showContent
            ],
            [
                'name' => "SIXDO Fall Winter 2024",
                'canonical' => 'sixdo-fall-winter-2024',
                'image' => $runwayImages[1 % $runwayCount] ?? 'userfiles/image/gallery/SIXDO FASHION Gallary_files/app-f_1781258111.jpg',
                'album' => array_slice($runwayImages, 10, 8),
                'description' => 'Show diễn Thu Đông 2024 của SIXDO giới thiệu các mẫu thiết kế sang trọng giữ ấm cho mùa lạnh.',
                'content' => 'Sự kết hợp hoàn hảo giữa dạ tweed cao cấp và lụa mềm mại tạo nên dấu ấn sang trọng tinh tế.'
            ],
            [
                'name' => "SIXDO Resort Show 2024",
                'canonical' => 'sixdo-resort-show-2024',
                'image' => $runwayImages[2 % $runwayCount] ?? 'userfiles/image/gallery/SIXDO FASHION Gallary_files/app-f_1781258111.jpg',
                'album' => array_slice($runwayImages, 20, 8),
                'description' => 'Bộ sưu tập du lịch phóng khoáng tôn vinh tự do và sự sang trọng nhẹ nhàng.',
                'content' => 'Bay bổng cùng gió biển với những tà váy maxi lụa tơ tằm mềm mại đầy quyến rũ.'
            ],
        ];

        foreach ($showGalleries as $idx => $sGal) {
            $gallery = Gallery::create([
                'gallery_catalogue_id' => $catShow->id,
                'image' => $sGal['image'],
                'album' => json_encode($sGal['album']),
                'publish' => 2,
                'order' => 10 - $idx,
                'user_id' => 1,
            ]);

            $gallery->languages()->attach(1, [
                'name' => $sGal['name'],
                'canonical' => $sGal['canonical'],
                'meta_title' => $sGal['name'],
                'description' => $sGal['description'],
                'content' => $sGal['content'],
            ]);

            DB::table('gallery_catalogue_gallery')->insert([
                'gallery_catalogue_id' => $catShow->id,
                'gallery_id' => $gallery->id,
            ]);

            Router::create([
                'canonical' => $sGal['canonical'],
                'module_id' => $gallery->id,
                'language_id' => 1,
                'controllers' => 'App\Http\Controllers\Frontend\GalleryController',
            ]);
        }

        // 8. Seed Galleries under "Instagram"
        $instaGalleries = [
            [
                'name' => 'SIXDO Casual Outfits',
                'canonical' => 'sixdo-casual-outfits',
                'image' => $runwayImages[3 % $runwayCount],
                'album' => array_slice($runwayImages, 30, 6)
            ],
            [
                'name' => 'Celebrities in SIXDO',
                'canonical' => 'celebrities-in-sixdo',
                'image' => $runwayImages[4 % $runwayCount],
                'album' => array_slice($runwayImages, 40, 6)
            ],
            [
                'name' => 'SIXDO Streetstyle',
                'canonical' => 'sixdo-streetstyle',
                'image' => $runwayImages[5 % $runwayCount],
                'album' => array_slice($runwayImages, 50, 6)
            ],
        ];

        foreach ($instaGalleries as $idx => $iGal) {
            $gallery = Gallery::create([
                'gallery_catalogue_id' => $catInsta->id,
                'image' => $iGal['image'],
                'album' => json_encode($iGal['album']),
                'publish' => 2,
                'order' => 10 - $idx,
                'user_id' => 1,
            ]);

            $gallery->languages()->attach(1, [
                'name' => $iGal['name'],
                'canonical' => $iGal['canonical'],
                'meta_title' => $iGal['name'],
                'description' => 'Hình ảnh được chia sẻ trực tiếp từ trang Instagram chính thức của SIXDO.',
                'content' => 'Hashtag #sixdo và chia sẻ những khoảnh khắc thời trang cùng chúng tôi.',
            ]);

            DB::table('gallery_catalogue_gallery')->insert([
                'gallery_catalogue_id' => $catInsta->id,
                'gallery_id' => $gallery->id,
            ]);

            Router::create([
                'canonical' => $iGal['canonical'],
                'module_id' => $gallery->id,
                'language_id' => 1,
                'controllers' => 'App\Http\Controllers\Frontend\GalleryController',
            ]);
        }

        echo "Gallery Seeder completed successfully.\n";
    }
}
