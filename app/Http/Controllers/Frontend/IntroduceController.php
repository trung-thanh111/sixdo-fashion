<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendController;
use App\Repositories\Core\IntroduceRepository;
use Illuminate\Http\Request;

class IntroduceController extends FrontendController
{
    protected $introduceRepository;

    public function __construct(
        IntroduceRepository $introduceRepository
    ) {
        $this->introduceRepository = $introduceRepository;
        parent::__construct();
    }

    public function index()
    {
        $config = $this->config();
        
        $introduces = convert_array($this->introduceRepository->findByCondition(
            [
                ['language_id', '=', $this->language]
            ], TRUE
        ), 'keyword', 'content');

        $system = $this->system;
        
        $seo = [
            'meta_title' => 'Câu chuyện thương hiệu | SIXDO',
            'meta_keyword' => $this->system['seo_meta_keyword'] ?? '',
            'meta_description' => $this->system['seo_meta_description'] ?? '',
            'meta_image' => $this->system['seo_meta_images'] ?? '',
            'canonical' => write_url('cau-chuyen-thuong-hieu-st31'),
        ];
        
        $template = 'frontend.introduce.index';
        return view($template, compact(
            'config',
            'seo',
            'system',
            'introduces'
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
