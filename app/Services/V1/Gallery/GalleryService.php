<?php

namespace App\Services\V1\Gallery;

use App\Services\V1\BaseService;
use App\Repositories\Gallery\GalleryRepository;
use App\Repositories\Core\RouterRepository;

use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GalleryService extends BaseService
{
    protected $galleryRepository;
    protected $routerRepository;

    public function __construct(
        GalleryRepository $galleryRepository,
        RouterRepository $routerRepository,
    ){
        $this->galleryRepository = $galleryRepository;
        $this->routerRepository = $routerRepository;
        $this->controllerName = 'GalleryController';
    }

    private function whereRaw($request, $languageId, $galleryCatalogue = null){
        $rawCondition = [];
        if($request->integer('gallery_catalogue_id') > 0 || !is_null($galleryCatalogue)){
            $catId = ($request->integer('gallery_catalogue_id') > 0) ? $request->integer('gallery_catalogue_id') : $galleryCatalogue->id;
            $rawCondition['whereRaw'] =  [
                [
                    'tb3.gallery_catalogue_id IN (
                        SELECT id
                        FROM gallery_catalogues
                        JOIN gallery_catalogue_language ON gallery_catalogues.id = gallery_catalogue_language.gallery_catalogue_id
                        WHERE lft >= (SELECT lft FROM gallery_catalogues as gc WHERE gc.id = ?)
                        AND rgt <= (SELECT rgt FROM gallery_catalogues as gc WHERE gc.id = ?)
                        AND gallery_catalogue_language.language_id = '.$languageId.'
                    )',
                    [$catId, $catId]
                ]
            ];
        }
        return $rawCondition;
    }

    public function paginate($request, $languageId, $galleryCatalogue = null, $page = 1, $extend = [], $sort = null){
        if(!is_null($galleryCatalogue)){
            Paginator::currentPageResolver(function () use ($page) {
                return $page;
            });
        }
        $perPage = (!is_null($galleryCatalogue))  ? 15 : 20;
        $condition = [
            'keyword' => addslashes($request->input('keyword')),
            'publish' => $request->integer('publish'),
            'where' => [
                ['tb2.language_id', '=', $languageId],
            ],
        ];

        $paginationConfig = [
            'path' => ($extend['path']) ?? 'gallery/index', 
            'groupBy' => $this->paginateSelect()
        ];

        $orderBy = isset($sort) ? $sort : ['galleries.id', 'DESC'];
        $relations = ['gallery_catalogues'];
        $rawQuery = $this->whereRaw($request, $languageId, $galleryCatalogue);

        $joins = [
            ['gallery_language as tb2', 'tb2.gallery_id', '=', 'galleries.id'],
            ['gallery_catalogue_gallery as tb3', 'galleries.id', '=', 'tb3.gallery_id'],
        ];

        $galleries = $this->galleryRepository->pagination(
            $this->paginateSelect(), 
            $condition, 
            $perPage,
            $paginationConfig,  
            $orderBy,
            $joins,  
            $relations,
            $rawQuery
        ); 

        return $galleries;
    }

    public function create($request, $languageId){
        DB::beginTransaction();
        try{
            $gallery = $this->createGallery($request);
            if($gallery->id > 0){
                $this->updateLanguageForGallery($gallery, $request, $languageId);
                $this->updateCatalogueForGallery($gallery, $request);
                $this->createRouter($gallery, $request, $this->controllerName, $languageId);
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
            $gallery = $this->galleryRepository->findById($id);
            if($this->uploadGallery($gallery, $request)){
                $this->updateLanguageForGallery($gallery, $request, $languageId);
                $this->updateCatalogueForGallery($gallery, $request);
                $this->updateRouter(
                    $gallery, $request, $this->controllerName, $languageId
                );
            }
            DB::commit();
            return true;
        }catch(\Exception $e ){
            DB::rollBack();
            echo $e->getMessage();die();
            return false;
        }
    }

    public function destroy($id){
        DB::beginTransaction();
        try{
            $gallery = $this->galleryRepository->delete($id);
            $this->routerRepository->forceDeleteByCondition([
                ['module_id', '=', $id],
                ['controllers', '=', 'App\Http\Controllers\Frontend\GalleryController'],
            ]);
            DB::commit();
            return true;
        }catch(\Exception $e ){
            DB::rollBack();
            return false;
        }
    }

    private function createGallery($request){
        $payload = $request->only($this->payload());
        $payload['user_id'] = Auth::id();
        $payload['album'] = $this->formatAlbum($request);
        $gallery = $this->galleryRepository->create($payload);
        return $gallery;
    }

    private function uploadGallery($gallery, $request){
        $payload = $request->only($this->payload());
        $payload['album'] = $this->formatAlbum($request);
        return $this->galleryRepository->update($gallery->id, $payload);
    }

    private function updateLanguageForGallery($gallery, $request, $languageId){
        $payload = $request->only($this->payloadLanguage());
        $payload = $this->formatLanguagePayload($payload, $gallery->id, $languageId);
        $gallery->languages()->detach([$languageId, $gallery->id]);
        return $this->galleryRepository->createPivot($gallery, $payload, 'languages');
    }

    private function updateCatalogueForGallery($gallery, $request){
        $gallery->gallery_catalogues()->sync($this->catalogue($request));
    }

    private function formatLanguagePayload($payload, $galleryId, $languageId){
        $payload['canonical'] = Str::slug($payload['canonical']);
        $payload['language_id'] =  $languageId;
        $payload['gallery_id'] = $galleryId;
        return $payload;
    }

    private function catalogue($request){
        if($request->input('catalogue') != null){
            return array_unique(array_merge($request->input('catalogue'), [$request->gallery_catalogue_id]));
        }
        return [$request->gallery_catalogue_id];
    }

    private function paginateSelect(){
        return [
            'galleries.id', 
            'galleries.publish',
            'galleries.image',
            'galleries.order',
            'galleries.created_at',
            'tb2.name', 
            'tb2.description',
            'tb2.canonical',
        ];
    }

    private function payload(){
        return [
            'follow',
            'publish',
            'image',
            'album',
            'gallery_catalogue_id',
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
            'canonical',
        ];
    }
}
