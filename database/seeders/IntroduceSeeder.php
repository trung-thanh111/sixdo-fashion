<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Introduce;

class IntroduceSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing introduces
        DB::table('introduces')->truncate();

        $data = [
            'block_1_company' => 'SIXDO FASHION',
            'block_1_description' => '<p><strong>#SIXDO</strong> – không đơn thuần là cái đẹp của thời trang, chúng tôi khát khao kiến tạo những giá trị xã hội nhân văn, trở thành một lối sống để đồng hành cùng phụ nữ trên hành trình thấu cảm vẻ đẹp của chính mình</p>',
            'block_1_title' => 'SIXDO',
            'block_1_tax' => '0109345678',
            'block_1_year' => '2020',
            'block_1_rank' => 'Top 1 Việt Nam',
            'block_1_en' => 'SIXDO',
            'block_1_email' => 'contact@sixdo.vn',
            'block_1_hotline' => '1800 6650',
            'block_1_connect_count' => '100+ Cửa hàng',
            'block_1_image' => 'frontend/resources/img/cover-in-her-1782438472.webp',
            'block_1_fanpage_link' => 'https://www.facebook.com/sixdo.vn',
            'block_1_content' => '<p><img alt="cau chuyen thuong hieu" src="https://sixdo.vn/upload_images/images/2020/10/20/cau-chuyen-thuong-hieu.jpg" style="height: 100%; width: 100%;" /></p><p>&nbsp;</p><p>BRAND&nbsp;<big>STORY</big></p><p>&nbsp;</p><p><strong>#SIXDO &ndash; kh&ocirc;ng đơn thuần l&agrave; c&aacute;i đẹp của thời trang, ch&uacute;ng t&ocirc;i kh&aacute;t khao kiến tạo những gi&aacute; trị x&atilde; hội nh&acirc;n văn, trở th&agrave;nh một lối sống để đồng h&agrave;nh c&ugrave;ng phụ nữ tr&ecirc;n h&agrave;nh tr&igrave;nh thấu cảm vẻ đẹp của ch&iacute;nh m&igrave;nh</strong></p><p>&nbsp;</p><p>#SIXDO &ndash; đại diện cho s&aacute;u người con NTK Đỗ Mạnh Cường nhận nu&ocirc;i bởi gia đ&igrave;nh l&agrave; nguồn cảm hứng kh&ocirc;ng chỉ cho từng thiết kế m&agrave; cho cả thương hiệu #SIXDO. Kh&ocirc;ng chỉ hướng đến c&aacute;i đẹp đơn thuần, ch&uacute;ng t&ocirc;i hi vọng #SIXDO l&agrave; nơi sản sinh những gi&aacute; trị nh&acirc;n văn mang t&iacute;nh cộng đồng, hiện th&acirc;n cho sự thấu cảm v&agrave; y&ecirc;u thương d&agrave;nh cho bản th&acirc;n của những người phụ nữ. NTK Đỗ Mạnh Cường mong muốn #SIXDO kh&ocirc;ng dừng lại ở những thiết kế nhất thời m&agrave; sẽ trở th&agrave;nh một lối sống, đồng h&agrave;nh c&ugrave;ng người phụ nữ lan tỏa vẻ đẹp của ch&iacute;nh họ. Qua đ&oacute;, đ&iacute;ch đến cuối c&ugrave;ng của #SIXDO l&agrave; đề cao, kiến tạo v&agrave; khuyến kh&iacute;ch chủ nghĩa nh&acirc;n văn t&iacute;ch cực trong x&atilde; hội.</p><p>&nbsp;</p><p>Lắng nghe mong ước của những người phụ nữ, #SIXDO ra đời dựa tr&ecirc;n thực tế nhiều người mong muốn mặc trang phục của NTK Đỗ Mạnh Cường nhưng chưa đủ điều kiện. Với mức gi&aacute; tầm trung, ch&uacute;ng t&ocirc;i hi vọng #SIXDO l&agrave; cầu nối để mang tinh thần Đỗ Mạnh Cường tới to&agrave;n bộ những người phụ nữ Việt Nam một c&aacute;ch gần gũi hơn nhưng vẫn vẹn nguy&ecirc;n thanh lịch, tối giản v&agrave; sang trọng. Mọi sản phẩm đều được sản sinh từ tr&aacute;i tim của NTK Đỗ Mạnh Cường với triết l&yacute; thiết kế nguy&ecirc;n thủy &ldquo;Đặt chất lượng v&agrave; th&oacute;i quen của phụ nữ l&ecirc;n h&agrave;ng đầu&rdquo;. Ch&uacute;ng t&ocirc;i nghĩ đến từng v&otilde;ng lưng, c&aacute;i nhấc tay, từng mối quan t&acirc;m của người phụ nữ để đặt v&agrave;o tinh thần v&agrave; chất lượng của vải v&oacute;c v&agrave; thiết kế. Tham vọng với #SIXDO kh&ocirc;ng chỉ dừng lại ở thiết kế, ch&uacute;ng t&ocirc;i hướng đến tập kh&aacute;ch h&agrave;ng phủ rộng to&agrave;n quốc, mang c&aacute;i đẹp v&agrave; gi&aacute; trị x&atilde; hội nh&acirc;n văn tới những người phụ nữ ở mọi độ tuổi. Với nh&oacute;m kh&aacute;ch h&agrave;ng trẻ, #SIXDO mang theo hơi thở trẻ trung, hiện đại v&agrave; y&ecirc;u kiều th&agrave;nh thị. Với nh&oacute;m kh&aacute;ch h&agrave;ng trung ni&ecirc;n, #SIXDO sẽ l&agrave;m bạn h&agrave;i l&ograve;ng với n&eacute;t thanh lịch, cao qu&yacute;. D&ugrave; bạn l&agrave; ai, ở độ tuổi n&agrave;o, tinh thần #SIXDO sẽ lu&ocirc;n khơi gợi n&eacute;t tối giản, sang trọng v&agrave; thanh tho&aacute;t trong bạn,</p><p>&nbsp;</p><p>C&acirc;n bằng giữa gi&aacute; cả tầm trung m&agrave; vẫn đảm bảo chất lượng tối ưu l&agrave; một b&agrave;i to&aacute;n Đỗ Mạnh Cường vẫn kh&aacute;t khao hiện thực h&oacute;a. #SIXDO l&agrave; hiện thực ấy, định hướng l&agrave; thương hiệu mang tầm v&oacute;c quốc gia, s&aacute;nh vai với c&aacute;c thương hiệu chuỗi tr&ecirc;n thế giới trong thị trường Việt Nam.&nbsp;</p>',
            
            'block_1_box_1_number' => '6',
            'block_1_box_1_text' => 'Con nuôi Đỗ Mạnh Cường',
            'block_1_box_2_number' => '100+',
            'block_1_box_2_text' => 'Cửa hàng toàn quốc',
            'block_1_box_3_number' => '2020',
            'block_1_box_3_text' => 'Năm thành lập',
            'block_1_box_4_number' => '1000+',
            'block_1_box_4_text' => 'Mẫu thiết kế hàng năm',
            'block_1_box_5_number' => '10+',
            'block_1_box_5_text' => 'Show diễn lớn',
            'block_1_box_6_number' => '1',
            'block_1_box_6_text' => 'Thương hiệu quốc gia',
            
            'block_3_heading' => 'TINH THẦN SIXDO',
            'block_3_description' => 'Chất lượng cao - Kiểu dáng tối giản - Sang trọng lịch lãm',
            'block_3_image_1' => 'frontend/resources/img/a-1746408242.webp',
            'block_3_image_2' => 'frontend/resources/img/b-1746408249.webp',
            'block_3_image_3' => 'frontend/resources/img/c-1746408256.webp',
            
            'block_4_heading' => 'CÂU CHUYỆN THƯƠNG HIỆU',
            'block_4_description' => '<p>Lắng nghe mong ước của những người phụ nữ, <strong>#SIXDO</strong> ra đời dựa trên thực tế nhiều người mong muốn mặc trang phục của NTK Đỗ Mạnh Cường nhưng chưa đủ điều kiện. Với mức giá tầm trung, chúng tôi hi vọng <strong>#SIXDO</strong> là cầu nối để mang tinh thần Đỗ Mạnh Cường tới toàn bộ những người phụ nữ Việt Nam một cách gần gũi hơn nhưng vẫn vẹn nguyên thanh lịch, tối giản và sang trọng. Mọi sản phẩm đều được sản sinh từ trái tim của NTK Đỗ Mạnh Cường với triết lý thiết kế nguyên thủy <em>“Đặt chất lượng và thói quen của phụ nữ lên hàng đầu”</em>. Chúng tôi nghĩ đến từng võng lưng, cái nhấc tay, từng mối quan tâm của người phụ nữ để đặt vào tinh thần và chất lượng của vải vóc và thiết kế. Tham vọng với <strong>#SIXDO</strong> không chỉ dừng lại ở thiết kế, chúng tôi hướng đến tập khách hàng phủ rộng toàn quốc, mang cái đẹp và giá trị xã hội nhân văn tới những người phụ nữ ở mọi độ tuổi. Với nhóm khách hàng trẻ, <strong>#SIXDO</strong> mang theo hơi thở trẻ trung, hiện đại và yêu kiều thành thị. Với nhóm khách hàng trung niên, <strong>#SIXDO</strong> sẽ làm bạn hài lòng với nét thanh lịch, cao quý. Dù bạn là ai, ở độ tuổi nào, tinh thần <strong>#SIXDO</strong> sẽ luôn khơi gợi nét tối giản, sang trọng và thanh thoát trong bạn.</p>',
            'block_4_image' => 'frontend/resources/img/cover_le_jardin-1780536909.webp',
            'block_4_video' => '<iframe width="100%" height="315" src="https://www.youtube.com/embed/zHk0o6w_7cM" frameborder="0" allowfullscreen></iframe>',
            
            'block_5_small_heading' => 'TẦM NHÌN & KHÁT VỌNG',
            'block_5_heading' => 'Giá trị thực chất cho phụ nữ Việt',
            'block_5_description' => '<p>Cân bằng giữa giá cả tầm trung mà vẫn đảm bảo chất lượng tối ưu là một bài toán Đỗ Mạnh Cường vẫn khát khao hiện thực hóa. <strong>#SIXDO</strong> là hiện thực ấy, định hướng là thương hiệu mang tầm vóc quốc gia, sánh vai với các thương hiệu chuỗi trên thế giới trong thị trường Việt Nam.</p>',
            'block_5_image' => 'frontend/resources/img/cover-folded-1781143902.webp',
            
            'block_6_image' => 'frontend/resources/img/cover-city-1781749700.webp',
            'block_6_heading' => 'Giá trị cốt lõi',
            'block_6_description' => '<p>Những giá trị mà SIXDO luôn gìn giữ và theo đuổi trong suốt hành trình phát triển.</p>',
            'block_6_block_1_title' => 'Chất lượng cao cấp',
            'block_6_block_1_description' => 'Sử dụng chất liệu vải tuyển chọn cùng kỹ thuật cắt may dập ly đặc quyền.',
            'block_6_block_2_title' => 'Thiết kế tối giản',
            'block_6_block_2_description' => 'Mang đậm dấu ấn thanh lịch thời thượng của NTK Đỗ Mạnh Cường.',
            'block_6_block_3_title' => 'Giá trị nhân văn',
            'block_6_block_3_description' => 'Mục tiêu cuối cùng là mang cái đẹp và tình yêu thương lan tỏa đến mọi phụ nữ.',
            
            'block_7_image' => 'frontend/resources/img/app-in-her-1782438377.webp',
            'block_7_heading' => 'Sứ mệnh thời trang',
            'block_7_description' => '<p>SIXDO không chỉ bán quần áo, chúng tôi kiến tạo phong cách sống.</p>',
            'block_7_block_1_title' => 'Đồng hành cùng phụ nữ',
            'block_7_block_1_description' => 'Nâng niu, tôn vinh nét quyến rũ tự nhiên và sự tự tin của mỗi khách hàng.',
            'block_7_block_2_title' => 'Vì cộng đồng',
            'block_7_block_2_description' => 'Trích một phần doanh thu từ mỗi sản phẩm để đồng hành cùng các hoạt động thiện nguyện xã hội.',
            
            'block_8_heading' => 'Dịch vụ từ trái tim',
            'block_8_description' => '<p>SIXDO cam kết mang lại trải nghiệm mua sắm tuyệt vời nhất.</p>',
            'block_8_block_1_title' => 'Chính sách đặc quyền',
            'block_8_block_1_description' => 'Đổi trả dễ dàng, bảo hành đường may trọn đời cho mọi sản phẩm SIXDO.',
            'block_8_block_2_title' => 'Hỗ trợ 24/7',
            'block_8_block_2_description' => 'Đội ngũ tư vấn viên luôn sẵn sàng giải đáp thắc mắc và tư vấn phối đồ.',
            'block_8_block_3_title' => 'Giao hàng nhanh chóng',
            'block_8_block_3_description' => 'Miễn phí giao hàng toàn quốc với đơn hàng từ 1 triệu đồng.',
            'block_8_block_4_title' => 'Chăm sóc tận tâm',
            'block_8_block_4_description' => 'Dịch vụ sửa đồ theo số đo hoàn toàn miễn phí tại cửa hàng.',
            'block_8_block_5_title' => 'Ưu đãi thành viên',
            'block_8_block_5_description' => 'Tích điểm và hưởng đặc quyền VIP hấp dẫn cho khách hàng thân thiết.',
            
            'block_9_heading' => 'Tại sao chọn SIXDO?',
            'block_9_description' => '<p>Được tin dùng bởi hàng triệu phụ nữ Việt Nam và quốc tế.</p>',
            'block_9_block_1_title' => 'Dấu ấn nhà thiết kế',
            'block_9_block_1_description' => 'Thiết kế độc quyền bởi nhà thiết kế hàng đầu Đỗ Mạnh Cường.',
            'block_9_block_2_title' => 'Chất lượng chuẩn quốc tế',
            'block_9_block_2_description' => 'Quy trình kiểm soát chất lượng khắt khe từ sợi vải đến thành phẩm.',
            'block_9_block_3_title' => 'Giá cả hợp lý',
            'block_9_block_3_description' => 'Trải nghiệm thời trang cao cấp với mức giá dễ dàng tiếp cận.'
        ];

        foreach ($data as $key => $val) {
            Introduce::create([
                'language_id' => 1,
                'user_id' => 1,
                'keyword' => $key,
                'content' => $val,
            ]);
        }
    }
}
