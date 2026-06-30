<?php
namespace App\Classes;

class Introduce{

    public function config(){
        $data['block_1'] = [
            'label' => 'Câu chuyện thương hiệu (Giới thiệu)',
            'description' => 'Nhập toàn bộ nội dung giới thiệu vào khung soạn thảo dưới đây.',
            'value' => [
                'content' => ['type' => 'editor', 'label' => 'Nội dung chi tiết'],
            ]
        ];
        return $data;
    }
	
}
