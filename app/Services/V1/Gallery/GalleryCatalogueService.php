<?php

namespace App\Services\V1\Gallery;

use App\Services\V1\BaseService;
use App\Repositories\Gallery\GalleryCatalogueRepository;
use App\Repositories\Core\RouterRepository;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Classes\Nestedsetbie;
use Illuminate\Support\Str;

class GalleryCatalogueService extends BaseService
{
    protected $galleryCatalogueRepository;
    protected $routerRepository;
    protected $nestedset;
    protected $language;
    protected $controllerName = 'GalleryCatalogueController';

    public function __construct(
        GalleryCatalogueRepository $galleryCatalogueRepository,
        RouterRepository $routerRepository,
    ){
        $this->galleryCatalogueRepository = $galleryCatalogueRepository;
        $this->routerRepository = $routerRepository;
    }

    public function paginate($request, $languageId){
        $perPage = $request->integer('perpage');
        $condition = [
            'keyword' => addslashes($request->input('keyword')),
            'publish' => $request->integer('publish'),
            'where' => [
                ['tb2.language_id', '=', $languageId]
            ]
        ];
        $galleryCatalogues = $this->galleryCatalogueRepository->pagination(
            $this->paginateSelect(), 
            $condition, 
            $perPage,
            ['path' => 'gallery/catalogue/index'],  
            ['gallery_catalogues.lft', 'ASC'],
            [
                ['gallery_catalogue_language as tb2','tb2.gallery_catalogue_id', '=' , 'gallery_catalogues.id']
            ], 
            ['languages']
        );

        return $galleryCatalogues;
    }

    public function create($request, $languageId){
        DB::beginTransaction();
        try{
            $galleryCatalogue = $this->createCatalogue($request);
            if($galleryCatalogue->id > 0){
                $this->updateLanguageForCatalogue($galleryCatalogue, $request, $languageId);
                $this->createRouter($galleryCatalogue, $request, $this->controllerName, $languageId);
                $this->nestedset = new Nestedsetbie([
                    'table' => 'gallery_catalogues',
                    'foreignkey' => 'gallery_catalogue_id',
                    'language_id' =>  $languageId ,
                ]);
                $this->nestedset();
            }
            DB::commit();
            return true;
        }catch(\Exception $e ){
            DB::rollBack();
            echo $e->getMessage();die();
            return false;
        }
    }

    public function update($id, $request, $languageId){
        DB::beginTransaction();
        try{
            $galleryCatalogue = $this->galleryCatalogueRepository->findById($id);
            $flag = $this->updateCatalogue($galleryCatalogue, $request);
            if($flag == TRUE){
                $this->updateLanguageForCatalogue($galleryCatalogue, $request, $languageId);
                $this->updateRouter(
                    $galleryCatalogue, $request, $this->controllerName, $languageId
                );
                $this->nestedset = new Nestedsetbie([
                    'table' => 'gallery_catalogues',
                    'foreignkey' => 'gallery_catalogue_id',
                    'language_id' =>  $languageId ,
                ]);
                $this->nestedset();
            }
            DB::commit();
            return true;
        }catch(\Exception $e ){
            DB::rollBack();
            echo $e->getMessage();die();
            return false;
        }
    }

    public function destroy($id, $languageId){
        DB::beginTransaction();
        try{
            $galleryCatalogue = $this->galleryCatalogueRepository->delete($id);
            $this->routerRepository->forceDeleteByCondition([
                ['module_id', '=', $id],
                ['controllers', '=', 'App\Http\Controllers\Frontend\GalleryCatalogueController'],
            ]);

            $this->nestedset = new Nestedsetbie([
                'table' => 'gallery_catalogues',
                'foreignkey' => 'gallery_catalogue_id',
                'language_id' =>  $languageId ,
            ]);
            $this->nestedset();

            DB::commit();
            return true;
        }catch(\Exception $e ){
            DB::rollBack();
            echo $e->getMessage();die();
            return false;
        }
    }

    private function createCatalogue($request){
        $payload = $request->only($this->payload());
        $payload['album'] = $this->formatAlbum($request);
        $payload['user_id'] = Auth::id();
        $galleryCatalogue = $this->galleryCatalogueRepository->create($payload);
        return $galleryCatalogue;
    }

    private function updateCatalogue($galleryCatalogue, $request){
        $payload = $request->only($this->payload());
        $payload['album'] = $this->formatAlbum($request);
        $flag = $this->galleryCatalogueRepository->update($galleryCatalogue->id, $payload);
        return $flag;
    }

    private function updateLanguageForCatalogue($galleryCatalogue, $request, $languageId){
        $payload = $this->formatLanguagePayload($galleryCatalogue, $request, $languageId);
        $galleryCatalogue->languages()->detach([$languageId, $galleryCatalogue->id]);
        $language = $this->galleryCatalogueRepository->createPivot($galleryCatalogue, $payload, 'languages');
        return $language;
    }

    private function formatLanguagePayload($galleryCatalogue, $request, $languageId){
        $payload = $request->only($this->payloadLanguage());
        $payload['canonical'] = Str::slug($payload['canonical']);
        $payload['language_id'] =  $languageId;
        $payload['gallery_catalogue_id'] = $galleryCatalogue->id;
        return $payload;
    }

    private function paginateSelect(){
        return [
            'gallery_catalogues.id', 
            'gallery_catalogues.publish',
            'gallery_catalogues.image',
            'gallery_catalogues.level',
            'gallery_catalogues.order',
            'tb2.name', 
            'tb2.canonical',
        ];
    }

    private function payload(){
        return [
            'parent_id',
            'follow',
            'publish',
            'image',
            'album',
        ];
    }

    private function payloadLanguage(){
        return [
            'name',
            'description',
            'content',
            'meta_title',
            'meta_keyword',
            'meta_description',
            'canonical'
        ];
    }
}
