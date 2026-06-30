<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendController;
use Illuminate\Http\Request;
use App\Repositories\Gallery\GalleryCatalogueRepository;
use App\Services\V1\Gallery\GalleryCatalogueService;
use App\Services\V1\Gallery\GalleryService;
use App\Repositories\Gallery\GalleryRepository;
use App\Services\V1\Core\WidgetService;

use Jenssegers\Agent\Facades\Agent;
use App\Models\Gallery;

class GalleryController extends FrontendController
{
    protected $language;
    protected $system;
    protected $galleryCatalogueRepository;
    protected $galleryCatalogueService;
    protected $galleryService;
    protected $galleryRepository;
    protected $widgetService;

    public function __construct(
        GalleryCatalogueRepository $galleryCatalogueRepository,
        GalleryCatalogueService $galleryCatalogueService,
        GalleryService $galleryService,
        GalleryRepository $galleryRepository,
        WidgetService $widgetService,
    ){
        $this->galleryCatalogueRepository = $galleryCatalogueRepository;
        $this->galleryCatalogueService = $galleryCatalogueService;
        $this->galleryService = $galleryService;
        $this->galleryRepository = $galleryRepository;
        $this->widgetService = $widgetService;
        parent::__construct(); 
    }

    public function index($id, $request){
        $language = $this->language;
        $gallery = $this->galleryRepository->getGalleryById($id, $this->language, config('apps.general.defaultPublish'));
        if(is_null($gallery)){
            abort(404);
        }
        $galleryCatalogue = $this->galleryCatalogueRepository->getGalleryCatalogueById($gallery->gallery_catalogue_id, $this->language);

        $breadcrumb = $this->galleryCatalogueRepository->breadcrumb($galleryCatalogue, $this->language);

        $asideGallery = $this->galleryService->paginate(
            $request, 
            $this->language, 
            $galleryCatalogue, 
            1,
            ['path' => $galleryCatalogue->canonical],
        );

        $widgets = $this->widgetService->getWidget([
            ['keyword' => 'featured-products'],
            ['keyword' => 'product-category', 'children' => true],
            ['keyword' => 'product-category-highlight', 'object' => true],
            ['keyword' => 'about-us-2'],
        ], $this->language);
        
        $config = $this->config();
        $system = $this->system;
        $seo = seo($gallery);
        
        $template = 'frontend.gallery.gallery.index';

        return view($template, compact(
            'config',
            'seo',
            'system',
            'breadcrumb',
            'galleryCatalogue',
            'gallery',
            'asideGallery',
            'widgets'
        ));
    }

    private function config(){
        return [
            'language' => $this->language,
            'js' => [
                'frontend/core/library/cart.js',
                'frontend/core/library/product.js',
                'frontend/core/library/review.js',
                'https://prohousevn.com/scripts/fancybox-3/dist/jquery.fancybox.min.js'
            ],
            'css' => [
                'frontend/core/css/product.css',
                'https://prohousevn.com/scripts/fancybox-3/dist/jquery.fancybox.min.css'
            ]
        ];
    }
}
