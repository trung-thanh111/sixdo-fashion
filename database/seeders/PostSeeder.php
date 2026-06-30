<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Post;
use App\Models\PostCatalogue;
use App\Models\Router;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Truncate existing posts and post_catalogues
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('posts')->truncate();
        DB::table('post_language')->truncate();
        DB::table('post_catalogues')->truncate();
        DB::table('post_catalogue_language')->truncate();
        DB::table('post_catalogue_post')->truncate();
        DB::table('routers')->where('controllers', 'like', '%Post%')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Create Root Catalogue "Tin tức"
        $rootCat = PostCatalogue::create([
            'parent_id' => 0,
            'lft' => 1,
            'rgt' => 6,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
            'order' => 10,
        ]);
        $rootCat->languages()->attach(1, [
            'name' => 'Tin tức',
            'canonical' => 'tin-tuc',
            'meta_title' => 'Tin tức',
            'meta_description' => 'Tin tức thời trang SIXDO mới nhất',
        ]);
        Router::create([
            'canonical' => 'tin-tuc',
            'module_id' => $rootCat->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\PostCatalogueController',
        ]);

        // Create Catalogue "Về chúng tôi"
        $catIntro = PostCatalogue::create([
            'parent_id' => 0,
            'lft' => 7,
            'rgt' => 8,
            'level' => 1,
            'publish' => 2,
            'user_id' => 1,
            'order' => 5,
        ]);
        $catIntro->languages()->attach(1, [
            'name' => 'Về chúng tôi',
            'canonical' => 've-chung-toi',
            'meta_title' => 'Về chúng tôi',
            'meta_description' => 'Câu chuyện thương hiệu SIXDO FASHION',
        ]);
        Router::create([
            'canonical' => 've-chung-toi',
            'module_id' => $catIntro->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\PostCatalogueController',
        ]);

        // 3. Create Sub-Catalogue "BÁO CHÍ"
        $catBaoChi = PostCatalogue::create([
            'parent_id' => $rootCat->id,
            'lft' => 2,
            'rgt' => 3,
            'level' => 2,
            'publish' => 2,
            'user_id' => 1,
            'order' => 9,
        ]);
        $catBaoChi->languages()->attach(1, [
            'name' => 'BÁO CHÍ',
            'canonical' => 'tin-tuc-sixdo-cn96',
            'meta_title' => 'Báo chí nói về SIXDO',
            'meta_description' => 'Các bài viết báo chí nói về SIXDO FASHION',
        ]);
        Router::create([
            'canonical' => 'tin-tuc-sixdo-cn96',
            'module_id' => $catBaoChi->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\PostCatalogueController',
        ]);

        // 4. Create Sub-Catalogue "SIXDO FASHION SHOW"
        $catShow = PostCatalogue::create([
            'parent_id' => $rootCat->id,
            'lft' => 4,
            'rgt' => 5,
            'level' => 2,
            'publish' => 2,
            'user_id' => 1,
            'order' => 8,
        ]);
        $catShow->languages()->attach(1, [
            'name' => 'SIXDO FASHION SHOW',
            'canonical' => 'sixdo-fashion-show-cn106',
            'meta_title' => 'SIXDO Fashion Show',
            'meta_description' => 'Các show diễn thời trang đẳng cấp của SIXDO',
        ]);
        Router::create([
            'canonical' => 'sixdo-fashion-show-cn106',
            'module_id' => $catShow->id,
            'language_id' => 1,
            'controllers' => 'App\Http\Controllers\Frontend\PostCatalogueController',
        ]);

        // 5. Parse content of Post 1 from post detail.html
        $detailPath = 'C:\\Users\\ASUS\\Downloads\\post detail.html';
        $post1Content = '';
        if (file_exists($detailPath)) {
            $html = file_get_contents($detailPath);
            // Extract content inside <div class="c-content_detail " ...>...</div>
            if (preg_match('/<div class="c-content_detail\s*"[^>]*>(.*?)<\/div>\s*<!--\s*<div class="box-face-google">/s', $html, $matches)) {
                $post1Content = trim($matches[1]);
            }
        }

        // Fallback content if file not read
        if (empty($post1Content)) {
            $post1Content = '
                <p>Tháng 6/2026, SIXDO tiếp tục đón nhận một dấu mốc đáng tự hào khi nhân viên đại diện thương hiệu đã xuất sắc giành Giải Nhất cuộc thi “Best Brand Staff Award” do LOTTE Department Store tổ chức.</p>
                <h2>Thành tích được tạo nên từ sự tận tâm</h2>
                <p>“Best Brand Staff Award” là chương trình vinh danh những nhân viên bán hàng xuất sắc đang làm việc tại các thương hiệu thuộc hệ thống LOTTE Department Store.</p>
                <p><img alt="" src="userfiles/image/post/z7927179514903_621057963998d1eeec7152e40fbe9710.jpg" style="height:750px; width:1000px"></p>
                <h2>Lấy khách hàng làm trung tâm</h2>
                <p>Trong hành trình phát triển, SIXDO luôn xác định khách hàng là trung tâm của mọi quyết định và chiến lược kinh doanh.</p>
            ';
        }

        // Clean local images path in parsed content to public asset path
        $post1Content = str_replace('./post detail_files/', 'userfiles/image/post/', $post1Content);

        // 6. Define posts to seed
        $postsData = [
            [
                'title' => 'SIXDO VINH DANH NHÂN VIÊN XUẤT SẮC “BEST BRAND STAFF AWARD” TẠI LOTTE DEPARTMENT STORE',
                'canonical' => 'sixdo-vinh-danh-nhan-vien-xuat-sac-best-brand-staff-award-2026-tai-lotte-department-store-n506',
                'image' => 'userfiles/image/post/z7927179514903_621057963998d1eeec7152e40fbe9710-1781257655.jpg',
                'description' => 'Tháng 6/2026, SIXDO tiếp tục đón nhận một dấu mốc đáng tự hào khi nhân viên đại diện thương hiệu đã xuất sắc giành Giải Nhất cuộc thi “Best Brand Staff Award” do LOTTE Department Store tổ chức.',
                'content' => $post1Content,
                'catalogue_id' => $catBaoChi->id,
                'order' => 100,
                'created_at' => '2026-06-12 16:47:00',
            ],
            [
                'title' => 'SIXDO TỰ HÀO VINH DANH NHÂN VIÊN XUẤT SẮC GIÀNH GIẢI NHẤT CUỘC THI “SIÊU SAO THU NGÂN 2026” TẠI AEON MALL HÀ ĐÔNG',
                'canonical' => 'sixdo-tu-hao-vinh-danh-nhan-vien-xuat-sac-gianh-giai-nhat-cuoc-thi-sieu-sao-thu-ngan-2026-tai-aeon-mall-ha-dong-n505',
                'image' => 'userfiles/image/post/z7927177422922_cf5dfdad8dd49c8dc2e74caeab52db-1781236385.jpg',
                'description' => 'SIXDO tự hào vinh danh nhân viên xuất sắc giành giải Nhất cuộc thi Siêu sao thu ngân 2026 tại Aeon Mall Hà Đông, ghi dấu ấn với dịch vụ xuất sắc và phong cách phục vụ chuyên nghiệp.',
                'content' => '<p>Cuộc thi Siêu sao thu ngân là sân chơi chuyên nghiệp nơi đội ngũ nhân viên SIXDO khẳng định tài năng và sự tận tụy trong phục vụ khách hàng.</p>',
                'catalogue_id' => $catBaoChi->id,
                'order' => 99,
                'created_at' => '2026-06-12 10:53:00',
            ],
            [
                'title' => '“FOLDED DREAMS” - Khi diễn viên Lương Thanh bước vào thế giới nếp gấp của SIXDO',
                'canonical' => 'folded-dreams-khi-dien-vien-luong-thanh-buoc-vao-the-gioi-nep-gap-cua-sixdo-n502',
                'image' => 'userfiles/image/post/z7804108194900_05651f59cdf3a982aaddd8edf1cac18c-1778228771.jpg',
                'description' => 'Diễn viên Lương Thanh đầy cuốn hút và dịu dàng khi xuất hiện trong bộ ảnh thời trang mới nhất “Folded Dreams” của SIXDO.',
                'content' => '<p>Folded Dreams khai thác vẻ đẹp mềm mại của các nếp gấp dập ly đặc quyền kết hợp cùng nét duyên dáng thanh lịch của diễn viên Lương Thanh.</p>',
                'catalogue_id' => $catBaoChi->id,
                'order' => 98,
                'created_at' => '2026-05-08 15:23:00',
            ],
            [
                'title' => 'phunustyle.vn - “Folded Dreams” by SIXDO - Nghệ thuật xếp nếp từ công nghệ dập ly đặc quyền',
                'canonical' => 'phunustylevn-folded-dreams-by-sixdo-nghe-thuat-xep-nep-tu-cong-nghe-dap-ly-dac-quyen-n501',
                'image' => 'userfiles/image/post/z7804108285313_fe224951f16cb7ff5dc90a9aadefb2b5-1778228244.jpg',
                'description' => 'Trang tin Phụ Nữ Style ca ngợi bộ sưu tập Folded Dreams mới nhất của SIXDO cùng công nghệ tạo nếp dập ly độc quyền tạo nên đẳng cấp thời trang.',
                'content' => '<p>Công nghệ xếp ly độc quyền từ SIXDO FASHION giúp giữ phom dáng hoàn hảo qua thời gian, tôn vinh nét quyến rũ thời thượng của quý cô hiện đại.</p>',
                'catalogue_id' => $catBaoChi->id,
                'order' => 97,
                'created_at' => '2026-05-08 15:16:00',
            ],
            [
                'title' => 'Cafebiz - SIXDO ra mắt SIXDO HOME - Khi phong cách sống được tiếp nối từ thời trang đến không gian',
                'canonical' => 'cafebiz-sixdo-ra-mat-sixdo-home-khi-phong-cach-song-duoc-tiep-noi-tu-thoi-trang-den-khong-gian-n500',
                'image' => 'userfiles/image/post/photo-2-17757275349171369176554-1776395030.jpg',
                'description' => 'Sự kiện ra mắt SIXDO HOME đánh dấu bước tiến chuyển mình của SIXDO vào không gian sống đẳng cấp, mang trọn tinh thần thời trang tinh tế.',
                'content' => '<p>SIXDO HOME đem đến những lựa chọn nội thất, trang trí gia đình sang trọng, phản ánh cá tính độc đáo của gia chủ đầy chiều sâu nghệ thuật.</p>',
                'catalogue_id' => $catBaoChi->id,
                'order' => 96,
                'created_at' => '2026-04-17 09:49:00',
            ],
            [
                'title' => 'Nàng Mơ hóa quý cô Parisian khắc họa vẻ đẹp dịu dàng của Douceur de Tweed',
                'canonical' => 'nang-mo-hoa-quy-co-parisian-khac-hoa-ve-dep-diu-dang-cua-douceur-de-tweed-n491',
                'image' => 'userfiles/image/post/cover-page-mơ-1763108214.jpg',
                'description' => 'Bộ sưu tập chất liệu Tweed thượng hạng Douceur de Tweed đưa các nàng thơ SIXDO vào không gian lãng mạn đầy chất thơ nước Pháp.',
                'content' => '<p>Tweed luôn là biểu tượng thời thượng vượt thời gian. Những thiết kế trong bộ sưu tập Douceur de Tweed mang màu sắc ấm áp cùng đường may tinh tế.</p>',
                'catalogue_id' => $catBaoChi->id,
                'order' => 95,
                'created_at' => '2025-11-14 15:10:00',
            ],
            [
                'title' => 'Bộ sưu tập SIXDO của Đỗ Mạnh Cường xuất hiện trên tạp chí thời trang danh giá Vogue: Niềm tự hào của thời trang Việt tại Thượng Hải',
                'canonical' => 'bo-suu-tap-sixdo-cua-do-manh-cuong-xuat-hien-tren-tap-chi-thoi-trang-danh-gia-vogue-niem-tu-hao-cua-thoi-trang-viet-tai-thuong-hai-n432',
                'image' => 'userfiles/image/post/0629-sixdo-shanghai-fw-foto-kiengcan-team-1729159249.jpeg',
                'description' => 'Tạp chí thời trang quốc tế danh giá Vogue đưa tin đậm nét về show diễn của NTK Đỗ Mạnh Cường tại Thượng Hải, khẳng định vị thế thời trang Việt.',
                'content' => '<p>Sự xuất hiện của SIXDO trên Vogue là cột mốc khẳng định giá trị thương hiệu vươn tầm quốc tế của SIXDO FASHION.</p>',
                'catalogue_id' => $catBaoChi->id,
                'order' => 94,
                'created_at' => '2025-10-17 12:00:00',
            ],
            // Sixdo Fashion Show category posts
            [
                'title' => 'SIXDO FASHION SHOW SPRING SUMMER 2025 - KHỞI NGUỒN CỦA NHỮNG CẢM HỨNG MỚI',
                'canonical' => 'sixdo-fashion-show-spring-summer-2025-n420',
                'image' => 'userfiles/image/post/cover-page-mơ-1763108214.jpg',
                'description' => 'Buổi trình diễn thời trang xuân hè 2025 đầy sắc màu của SIXDO quy tụ dàn ngôi sao hàng đầu Việt Nam.',
                'content' => '<p>Show diễn trình làng hơn 100 thiết kế ấn tượng mở màn cho xu hướng thời trang mùa mới đầy phong cách.</p>',
                'catalogue_id' => $catShow->id,
                'order' => 90,
                'created_at' => '2025-09-20 20:00:00',
            ],
            [
                'title' => 'HÀNH TRÌNH TẠO NÊN SÂN KHẤU CLASSIC TRONG SHOW DIỄN SIXDO 2024',
                'canonical' => 'hanh-trinh-tao-nen-san-khau-classic-trong-show-dien-sixdo-2024-n419',
                'image' => 'userfiles/image/post/photo-2-17757275349171369176554-1776395030.jpg',
                'description' => 'Hậu trường thiết kế sân khấu hoành tráng tái hiện phong cách cổ điển lãng mạn tại SIXDO FASHION SHOW.',
                'content' => '<p>Để xây dựng nên một không gian trình diễn hoàn mỹ, đội ngũ thiết kế đã làm việc liên tục trong nhiều tuần lễ.</p>',
                'catalogue_id' => $catShow->id,
                'order' => 89,
                'created_at' => '2024-11-15 14:00:00',
            ],
            [
                'title' => 'NHỮNG GƯƠNG MẶT ĐÌNH ĐÁM GÓP MẶT TRÊN SÀN RUNWAY CỦA NTK ĐỖ MẠNH CƯỜNG',
                'canonical' => 'nhung-guong-mat-dinh-dam-gop-mat-tren-san-runway-cua-ntk-do-manh-cuong-n418',
                'image' => 'userfiles/image/post/0629-sixdo-shanghai-fw-foto-kiengcan-team-1729159249.jpeg',
                'description' => 'Dàn siêu mẫu, hoa hậu hàng đầu Việt Nam sải bước đầy tự tin khoác lên mình các tuyệt tác từ SIXDO.',
                'content' => '<p>Sự chỉn chu trong từng bước đi runway mang đến trải nghiệm nghệ thuật thị giác trọn vẹn và cuốn hút cho người xem.</p>',
                'catalogue_id' => $catShow->id,
                'order' => 88,
                'created_at' => '2024-10-18 19:30:00',
            ]
        ];

        foreach ($postsData as $index => $item) {
            $post = Post::create([
                'post_catalogue_id' => $item['catalogue_id'],
                'image' => $item['image'],
                'publish' => 2,
                'order' => $item['order'],
                'user_id' => 1,
                'created_at' => $item['created_at'],
                'updated_at' => $item['created_at'],
            ]);

            $post->languages()->attach(1, [
                'name' => $item['title'],
                'canonical' => $item['canonical'],
                'meta_title' => $item['title'],
                'meta_description' => $item['description'],
                'description' => $item['description'],
                'content' => $item['content'],
            ]);

            // Add router link
            Router::create([
                'canonical' => $item['canonical'],
                'module_id' => $post->id,
                'language_id' => 1,
                'controllers' => 'App\Http\Controllers\Frontend\PostController',
            ]);

            // Map to relations
            DB::table('post_catalogue_post')->insert([
                'post_catalogue_id' => $item['catalogue_id'],
                'post_id' => $post->id,
            ]);

            // Also map to root catalogue
            DB::table('post_catalogue_post')->insert([
                'post_catalogue_id' => $rootCat->id,
                'post_id' => $post->id,
            ]);
        }
    }
}
