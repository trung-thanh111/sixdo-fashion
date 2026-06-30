<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendController;
use Illuminate\Http\Request;

class SystemPageController extends FrontendController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function uniform()
    {
        $config = $this->config();
        $system = $this->system;

        $seo = [
            'meta_title' => 'Đồng phục | SIXDO',
            'meta_keyword' => $system['seo_meta_keyword'] ?? '',
            'meta_description' => $system['seo_meta_description'] ?? '',
            'meta_image' => $system['seo_meta_images'] ?? '',
            'canonical' => write_url('dong-phuc'),
        ];

        $template = 'frontend.system_page.uniform';
        return view($template, compact(
            'config',
            'seo',
            'system'
        ));
    }

    public function purchasePolicy()
    {
        $config = $this->config();
        $system = $this->system;

        $seo = [
            'meta_title' => 'Chính sách mua hàng | SIXDO',
            'meta_keyword' => $system['seo_meta_keyword'] ?? '',
            'meta_description' => $system['seo_meta_description'] ?? '',
            'meta_image' => $system['seo_meta_images'] ?? '',
            'canonical' => write_url('chinh-sach-mua-hang'),
        ];

        $template = 'frontend.system_page.purchase_policy';
        return view($template, compact(
            'config',
            'seo',
            'system'
        ));
    }

    private function config()
    {
        return [
            'language' => $this->language,
            'css' => [
                '__frontend/resources/style.css'
            ],
            'js' => []
        ];
    }
}
