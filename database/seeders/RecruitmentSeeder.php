<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Recruitment;
use App\Models\Router;

class RecruitmentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Truncate existing recruitments and clear routers related to Recruitment
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('recruitments')->truncate();
        DB::table('recruitment_language')->truncate();
        DB::table('routers')->where('controllers', 'like', '%Recruitment%')->delete();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Insert permissions if they don't exist
        $permissions = [
            ['name' => 'Xem danh sách tuyển dụng', 'canonical' => 'recruitment.index'],
            ['name' => 'Thêm mới tuyển dụng', 'canonical' => 'recruitment.create'],
            ['name' => 'Cập nhật tuyển dụng', 'canonical' => 'recruitment.edit'],
            ['name' => 'Xóa tuyển dụng', 'canonical' => 'recruitment.delete'],
            ['name' => 'Xóa vĩnh viễn tuyển dụng', 'canonical' => 'recruitment.destroy'],
        ];

        foreach ($permissions as $perm) {
            DB::table('permissions')->updateOrInsert(
                ['canonical' => $perm['canonical']],
                ['name' => $perm['name'], 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Sync all permissions to user catalogue 1 (Admin)
        $permissionIds = DB::table('permissions')->pluck('id');
        $pivotData = $permissionIds->map(function ($permissionId) {
            return [
                'user_catalogue_id' => 1,
                'permission_id' => $permissionId,
            ];
        })->toArray();

        DB::table('user_catalogue_permission')->where('user_catalogue_id', 1)->delete();
        DB::table('user_catalogue_permission')->insert($pivotData);

        // 3. Define recruitments to seed
        $recruitmentsData = [
            [
                'name' => 'Admin kinh doanh bán lẻ',
                'canonical' => 'admin-kinh-doanh-dj51',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-06-19',
                'description' => 'Tìm kiếm ứng viên năng động cho vị trí Admin kinh doanh bán lẻ tại văn phòng Hà Nội.',
                'content' => '<h3>Mô tả công việc</h3><p>Hỗ trợ phòng kinh doanh bán lẻ thực hiện các báo cáo doanh số, theo dõi đơn hàng...</p>',
                'order' => 10,
            ],
            [
                'name' => 'Nhân viên vận hành sàn TMĐT',
                'canonical' => 'nhan-vien-van-hanh-san-tmdt-dj50',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-07-31',
                'description' => 'Vận hành và tối ưu hóa các gian hàng trên sàn thương mại điện tử Shopee, Lazada, Tiktok Shop.',
                'content' => '<h3>Mô tả công việc</h3><p>Đăng tải sản phẩm, theo dõi tồn kho, xử lý đơn hàng, triển khai các chương trình khuyến mãi...</p>',
                'order' => 9,
            ],
            [
                'name' => 'Nhân viên Tiền lương và phúc lợi (Khối cửa hàng)',
                'canonical' => 'nhan-vien-tien-luong-va-phuc-loi-khoi-cua-hang-dj49',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-07-11',
                'description' => 'Quản lý tiền lương, chấm công và các chế độ bảo hiểm cho nhân viên khối cửa hàng.',
                'content' => '<h3>Mô tả công việc</h3><p>Tính lương, quản lý phép năm, giải đáp thắc mắc về phúc lợi cho nhân viên...</p>',
                'order' => 8,
            ],
            [
                'name' => 'Nhân viên định mức giây giờ',
                'canonical' => 'nhan-vien-dinh-muc-giay-gio-dj48',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-07-31',
                'description' => 'Tính toán định mức thời gian sản xuất cho các sản phẩm may mặc.',
                'content' => '<h3>Mô tả công việc</h3><p>Phân tích quy trình may, đo lường thời gian thực tế, tối ưu hóa công đoạn...</p>',
                'order' => 7,
            ],
            [
                'name' => 'Kế toán kho Thành phẩm',
                'canonical' => 'ke-toan-kho-thanh-pham-dj46',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-07-31',
                'description' => 'Quản lý xuất nhập tồn kho hàng thành phẩm.',
                'content' => '<h3>Mô tả công việc</h3><p>Kiểm tra chứng từ, cập nhật hệ thống kế toán kho, đối chiếu số liệu...</p>',
                'order' => 6,
            ],
            [
                'name' => 'Admin kiểm soát nội bộ',
                'canonical' => 'admin-kiem-soat-noi-bo-dj45',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-07-07',
                'description' => 'Hỗ trợ công tác kiểm tra, giám sát tuân thủ quy trình nội bộ.',
                'content' => '<h3>Mô tả công việc</h3><p>Kiểm tra chứng từ, báo cáo, đánh giá rủi ro hoạt động...</p>',
                'order' => 5,
            ],
            [
                'name' => 'Nhân viên ra mẫu - Tuyển tại TP HCM',
                'canonical' => 'ky-thuat-ra-rap-tuyen-tai-tp-hcm-dj44',
                'type' => 'Toàn thời gian',
                'province' => 'Hồ Chí Minh',
                'expiry_date' => '2026-06-30',
                'description' => 'Thực hiện kỹ thuật ra mẫu, rập cho các thiết kế thời trang tại văn phòng Hồ Chí Minh.',
                'content' => '<h3>Mô tả công việc</h3><p>Đọc hiểu bản vẽ thiết kế, thực hiện cắt rập, chỉnh sửa form dáng mẫu...</p>',
                'order' => 4,
            ],
            [
                'name' => 'Kế toán kho Ecommerce',
                'canonical' => 'ke-toan-kho-ecommerce-dj43',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-07-31',
                'description' => 'Quản lý xuất nhập tồn kho dành riêng cho kênh thương mại điện tử.',
                'content' => '<h3>Mô tả công việc</h3><p>Đối soát đơn hàng đi, đơn hoàn trả, đảm bảo số liệu thực tế khớp hệ thống...</p>',
                'order' => 3,
            ],
            [
                'name' => 'Nhân viên quay dựng video tiktok',
                'canonical' => 'nhan-vien-quay-dung-video-tiktok-dj42',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-06-30',
                'description' => 'Quay dựng các nội dung video ngắn phục vụ kênh Tiktok của thương hiệu.',
                'content' => '<h3>Mô tả công việc</h3><p>Lên ý tưởng quay, setup bối cảnh, edit video, thêm hiệu ứng âm thanh hình ảnh bắt mắt...</p>',
                'order' => 2,
            ],
            [
                'name' => 'Tiktok content creator',
                'canonical' => 'tiktok-content-creator-dj41',
                'type' => 'Toàn thời gian',
                'province' => 'Hà Nội',
                'expiry_date' => '2026-06-30',
                'description' => 'Sáng tạo nội dung, lên kịch bản và làm gương mặt xuất hiện trên kênh Tiktok.',
                'content' => '<h3>Mô tả công việc</h3><p>Nghiên cứu trend mới, viết kịch bản chi tiết, diễn xuất/dẫn chương trình video...</p>',
                'order' => 1,
            ]
        ];

        foreach ($recruitmentsData as $item) {
            $rec = Recruitment::create([
                'publish' => 2,
                'order' => $item['order'],
                'expiry_date' => $item['expiry_date'],
                'user_id' => 1,
            ]);

            $rec->languages()->attach(1, [
                'name' => $item['name'],
                'canonical' => $item['canonical'],
                'type' => $item['type'],
                'province' => $item['province'],
                'description' => $item['description'],
                'content' => $item['content'],
                'meta_title' => $item['name'],
                'meta_description' => $item['description'],
            ]);

            Router::create([
                'canonical' => $item['canonical'],
                'module_id' => $rec->id,
                'language_id' => 1,
                'controllers' => 'App\Http\Controllers\Frontend\RecruitmentController',
            ]);
        }
    }
}
