<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendController;
use App\Repositories\Gallery\GalleryCatalogueRepository;
use App\Services\V1\Gallery\GalleryCatalogueService;
use App\Services\V1\Gallery\GalleryService;
use App\Services\V1\Core\WidgetService;
use App\Services\V1\Core\SlideService;

use App\Models\System;
use App\Enums\SlideEnum;
use Jenssegers\Agent\Facades\Agent;
use App\Models\Introduce;
use App\Models\Gallery;

class GalleryCatalogueController extends FrontendController
{
    protected $language;
    protected $system;
    protected $galleryCatalogueRepository;
    protected $galleryCatalogueService;
    protected $galleryService;
    protected $widgetService;
    protected $slideService;

    public function __construct(
        GalleryCatalogueRepository $galleryCatalogueRepository,
        GalleryCatalogueService $galleryCatalogueService,
        GalleryService $galleryService,
        WidgetService $widgetService,
        SlideService $slideService,
    ) {
        $this->galleryCatalogueRepository = $galleryCatalogueRepository;
        $this->galleryCatalogueService = $galleryCatalogueService;
        $this->galleryService = $galleryService;
        $this->widgetService = $widgetService;
        $this->slideService = $slideService;
        parent::__construct();
    }

    public function index($id, $request, $page = 1)
    {
        $galleryCatalogue = $this->galleryCatalogueRepository->getGalleryCatalogueById($id, $this->language);
        $galleryCatalogue->children = $this->galleryCatalogueRepository->findByCondition(
            [
                ['publish', '=', 2],
                ['parent_id', '=', $galleryCatalogue->id]
            ],
            true,
            [],
            ['order', 'desc']
        );
        
        $breadcrumb = $this->galleryCatalogueRepository->breadcrumb($galleryCatalogue, $this->language);
        $galleries = $this->galleryService->paginate(
            $request,
            $this->language,
            $galleryCatalogue,
            $page,
            ['path' => $galleryCatalogue->canonical],
            ['galleries.order', 'desc']
        );

        $widgets = $this->widgetService->getWidget([
            ['keyword' => 'featured-products'],
            ['keyword' => 'product-category', 'children' => true],
            ['keyword' => 'product-category-highlight', 'object' => true],
            ['keyword' => 'about-us-2'],
        ], $this->language);

        $slides = $this->slideService->getSlide(
            [SlideEnum::MAIN],
            $this->language
        );

        $template = 'frontend.gallery.catalogue.index';

        $config = $this->config();
        $system = $this->system;
        $seo = seo($galleryCatalogue, $page);
        $introduce = convert_array(Introduce::where('language_id', $this->language)->get(), 'keyword', 'content');
        
        return view($template, compact(
            'config',
            'seo',
            'system',
            'breadcrumb',
            'galleryCatalogue',
            'galleries',
            'widgets',
            'slides',
            'introduce'
        ));
    }

    private function config()
    {
        return [
            'language' => $this->language,
            'css' => [
                'frontend/resources/plugins/OwlCarousel2-2.3.4/dist/assets/owl.carousel.min.css',
                'frontend/resources/plugins/OwlCarousel2-2.3.4/dist/assets/owl.theme.default.min.css',
                'frontend/resources/css/custom.css'
            ],
            'js' => [
                'frontend/resources/plugins/OwlCarousel2-2.3.4/dist/owl.carousel.min.js',
                'frontend/resources/library/js/carousel.js',
                'https://getuikit.com/v2/src/js/components/sticky.js'
            ]
        ];
    }
}
