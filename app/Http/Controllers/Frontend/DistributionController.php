<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendController;
use App\Models\Distribution;
use App\Models\Province;
use App\Services\V1\Core\SlideService;
use Illuminate\Http\Request;

class DistributionController extends FrontendController
{
    protected $slideService;

    public function __construct(
        SlideService $slideService
    ) {
        $this->slideService = $slideService;
        parent::__construct();
    }

    public function index()
    {
        $config = $this->config();
        $system = $this->system;

        // Fetch stores
        $stores = Distribution::where('publish', 2)->orderBy('name', 'asc')->get();

        // Fetch provinces that have active stores
        $activeProvinceCodes = $stores->pluck('province_id')->unique()->toArray();
        $provinces = Province::whereIn('code', $activeProvinceCodes)->orderBy('name', 'asc')->get();

        // Fetch banner slider
        $slides = $this->slideService->getSlide(['banner-he-thong-cua-hang'], $this->language);

        $seo = [
            'meta_title' => 'Hệ thống cửa hàng | SIXDO',
            'meta_keyword' => $this->system['seo_meta_keyword'] ?? '',
            'meta_description' => $this->system['seo_meta_description'] ?? '',
            'meta_image' => $this->system['seo_meta_images'] ?? '',
            'canonical' => write_url('he-thong-cua-hang'),
        ];

        $template = 'frontend.distribution.index';
        return view($template, compact(
            'config',
            'seo',
            'system',
            'stores',
            'provinces',
            'slides'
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
