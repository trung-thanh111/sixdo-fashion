<?php

namespace App\Http\Controllers\Backend\V1\Gallery;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Services\V1\Gallery\GalleryCatalogueService;
use App\Repositories\Gallery\GalleryCatalogueRepository;

use App\Http\Requests\Gallery\StoreGalleryCatalogueRequest;
use App\Http\Requests\Gallery\UpdateGalleryCatalogueRequest;
use App\Http\Requests\Gallery\DeleteGalleryCatalogueRequest;
use App\Classes\Nestedsetbie;
use Auth;
use App\Models\Language;
use Illuminate\Support\Facades\App;

class GalleryCatalogueController extends Controller
{
    protected $galleryCatalogueService;
    protected $galleryCatalogueRepository;
    protected $nestedset;
    protected $language;

    public function __construct(
        GalleryCatalogueService $galleryCatalogueService,
        GalleryCatalogueRepository $galleryCatalogueRepository
    ){
        $this->middleware(function($request, $next){
            $locale = app()->getLocale();
            $language = Language::where('canonical', $locale)->first();
            $this->language = $language->id;
            $this->initialize();
            return $next($request);
        });

        $this->galleryCatalogueService = $galleryCatalogueService;
        $this->galleryCatalogueRepository = $galleryCatalogueRepository;
    }

    private function initialize(){
        $this->nestedset = new Nestedsetbie([
            'table' => 'gallery_catalogues',
            'foreignkey' => 'gallery_catalogue_id',
            'language_id' =>  $this->language,
        ]);
    } 
 
    public function index(Request $request){
        $this->authorize('modules', 'gallery.catalogue.index');
        $galleryCatalogues = $this->galleryCatalogueService->paginate($request, $this->language);
        $config = [
            'extendJs' => true,
            'model' => 'GalleryCatalogue',
        ];
        $config['seo'] = __('messages.galleryCatalogue');
        $template = 'backend.gallery.catalogue.index';
        return view('backend.dashboard.layout', compact(
            'template',
            'config',
            'galleryCatalogues'
        ));
    }

    public function create(){
        $this->authorize('modules', 'gallery.catalogue.create');
        $config = $this->configData();
        $config['seo'] = __('messages.galleryCatalogue');
        $config['method'] = 'create';
        $dropdown  = $this->nestedset->Dropdown();
        $template = 'backend.gallery.catalogue.store';
        return view('backend.dashboard.layout', compact(
            'template',
            'dropdown',
            'config',
        ));
    }

    public function store(StoreGalleryCatalogueRequest $request)
    {
        $success = $this->galleryCatalogueService->create($request, $this->language);

        if ($success) {
            if ($request->input('send') == 'send_and_stay') {
                return redirect()->back()->with('success', 'Thêm mới bản ghi thành công');
            }
            return redirect()->route('gallery.catalogue.index')->with('success', 'Thêm mới bản ghi thành công');
        }
        return redirect()->back()->with('error', 'Thêm mới bản ghi không thành công. Hãy thử lại');
    }

    public function edit($id){
        $this->authorize('modules', 'gallery.catalogue.update');
        $galleryCatalogue = $this->galleryCatalogueRepository->getGalleryCatalogueById($id, $this->language);
        $config = $this->configData();
        $config['seo'] = __('messages.galleryCatalogue');
        $config['method'] = 'edit';
        $dropdown  = $this->nestedset->Dropdown();
        $template = 'backend.gallery.catalogue.store';
        return view('backend.dashboard.layout', compact(
            'template',
            'config',
            'dropdown',
            'galleryCatalogue',
        ));
    }

    public function update($id, UpdateGalleryCatalogueRequest $request)
    {
        $queryString = base64_decode($request->getQueryString());

        if ($this->galleryCatalogueService->update($id, $request, $this->language)) {
            if ($request->input('send') == 'send_and_stay') {
                return redirect()
                    ->route('gallery.catalogue.edit', [$id, 'query' => base64_encode($queryString)])
                    ->with('success', 'Cập nhật bản ghi thành công');
            }

            return redirect()
                ->route('gallery.catalogue.index', $queryString)
                ->with('success', 'Cập nhật bản ghi thành công');
        }

        return redirect()
            ->back()
            ->with('error', 'Cập nhật bản ghi không thành công. Hãy thử lại');
    }

    public function delete($id){
        $this->authorize('modules', 'gallery.catalogue.destroy');
        $config['seo'] = __('messages.galleryCatalogue');
        $galleryCatalogue = $this->galleryCatalogueRepository->getGalleryCatalogueById($id, $this->language);
        $template = 'backend.gallery.catalogue.delete';
        return view('backend.dashboard.layout', compact(
            'template',
            'galleryCatalogue',
            'config',
        ));
    }

    public function destroy(DeleteGalleryCatalogueRequest $request, $id){
        if($this->galleryCatalogueService->destroy($id, $this->language)){
            return redirect()->route('gallery.catalogue.index')->with('success','Xóa bản ghi thành công');
        }
        return redirect()->route('gallery.catalogue.index')->with('error','Xóa bản ghi không thành công. Hãy thử lại');
    }

    private function configData(){
        return [
            'extendJs' => true
        ];
    }
}
