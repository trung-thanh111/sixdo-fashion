<?php

namespace App\Http\Controllers\Backend\V1\Gallery;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\V1\Gallery\GalleryService;
use App\Repositories\Gallery\GalleryRepository;

use App\Http\Requests\Gallery\StoreGalleryRequest;
use App\Http\Requests\Gallery\UpdateGalleryRequest;
use App\Classes\Nestedsetbie;
use App\Models\Language;

class GalleryController extends Controller
{
    protected $galleryService;
    protected $galleryRepository;
    protected $languageRepository;
    protected $language;
    protected $nestedset;

    public function __construct(
        GalleryService $galleryService,
        GalleryRepository $galleryRepository,
    ){
        $this->middleware(function($request, $next){
            $locale = app()->getLocale(); // vn en cn
            $language = Language::where('canonical', $locale)->first();
            $this->language = $language->id;
            $this->initialize();
            return $next($request);
        });

        $this->galleryService = $galleryService;
        $this->galleryRepository = $galleryRepository;
        $this->initialize();
    }

    private function initialize(){
        $this->nestedset = new Nestedsetbie([
            'table' => 'gallery_catalogues',
            'foreignkey' => 'gallery_catalogue_id',
            'language_id' =>  $this->language,
        ]);
    } 

    public function index(Request $request){
        $this->authorize('modules', 'gallery.index');
        $galleries = $this->galleryService->paginate($request, $this->language);
        $config = [
            'extendJs' => true,
            'model' => 'Gallery'
        ];
        $config['seo'] = __('messages.gallery');
        $template = 'backend.gallery.gallery.index';
        $dropdown  = $this->nestedset->Dropdown();
        return view('backend.dashboard.layout', compact(
            'template',
            'config',
            'dropdown',
            'galleries'
        ));
    }

    public function create(){
        $this->authorize('modules', 'gallery.create');
        $config = $this->configData();
        $config['seo'] = __('messages.gallery');
        $config['method'] = 'create';
        $dropdown  = $this->nestedset->Dropdown();
        $template = 'backend.gallery.gallery.store';
        return view('backend.dashboard.layout', compact(
            'template',
            'dropdown',
            'config',
        ));
    }

    public function store(StoreGalleryRequest $request)
    {
        $success = $this->galleryService->create($request, $this->language);

        if ($success) {
            if ($request->input('send') == 'send_and_stay') {
                return redirect()->back()->with('success', 'Thêm mới bản ghi thành công');
            }
            return redirect()->route('gallery.index')->with('success', 'Thêm mới bản ghi thành công');
        }
        return redirect()->back()->with('error', 'Thêm mới bản ghi không thành công. Hãy thử lại');
    }

    public function edit($id){
        $this->authorize('modules', 'gallery.update');
        $gallery = $this->galleryRepository->getGalleryById($id, $this->language);
        $config = $this->configData();
        $config['seo'] = __('messages.gallery');
        $config['method'] = 'edit';
        $dropdown  = $this->nestedset->Dropdown();
        $album = json_decode($gallery->album);
        $template = 'backend.gallery.gallery.store';
        return view('backend.dashboard.layout', compact(
            'template',
            'config',
            'dropdown',
            'gallery',
            'album',
        ));
    }

    public function update($id, UpdateGalleryRequest $request)
    {
        $queryString = base64_decode($request->getQueryString());

        if ($this->galleryService->update($id, $request, $this->language)) {
            if ($request->input('send') == 'send_and_stay') {
                return redirect()
                    ->route('gallery.edit', [$id, 'query' => base64_encode($queryString)])
                    ->with('success', 'Cập nhật bản ghi thành công');
            }

            return redirect()
                ->route('gallery.index', $queryString)
                ->with('success', 'Cập nhật bản ghi thành công');
        }

        return redirect()
            ->back()
            ->with('error', 'Cập nhật bản ghi không thành công. Hãy thử lại');
    }

    public function delete($id){
        $this->authorize('modules', 'gallery.destroy');
        $config['seo'] = __('messages.gallery');
        $gallery = $this->galleryRepository->getGalleryById($id, $this->language);
        $template = 'backend.gallery.gallery.delete';
        return view('backend.dashboard.layout', compact(
            'template',
            'gallery',
            'config',
        ));
    }

    public function destroy($id){
        if($this->galleryService->destroy($id)){
            return redirect()->route('gallery.index')->with('success','Xóa bản ghi thành công');
        }
        return redirect()->route('gallery.index')->with('error','Xóa bản ghi không thành công. Hãy thử lại');
    }

    private function configData(){
        return [
           'extendJs' => true
        ];
    }
}
