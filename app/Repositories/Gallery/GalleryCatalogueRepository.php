<?php

namespace App\Repositories\Gallery;

use App\Models\GalleryCatalogue;
use App\Repositories\BaseRepository;

class GalleryCatalogueRepository extends BaseRepository
{
    protected $model;

    public function __construct(
        GalleryCatalogue $model
    ){
        $this->model = $model;
        parent::__construct($model);
    }

    public function getGalleryCatalogueById(int $id = 0, $language_id = 0){
        return $this->model->select([
                'gallery_catalogues.id',
                'gallery_catalogues.parent_id',
                'gallery_catalogues.image',
                'gallery_catalogues.icon',
                'gallery_catalogues.album',
                'gallery_catalogues.publish',
                'gallery_catalogues.follow',
                'gallery_catalogues.lft',
                'gallery_catalogues.rgt',
                'gallery_catalogues.created_at',
                'tb2.name',
                'tb2.description',
                'tb2.content',
                'tb2.meta_title',
                'tb2.meta_keyword',
                'tb2.meta_description',
                'tb2.canonical',
            ]
        )
        ->join('gallery_catalogue_language as tb2', 'tb2.gallery_catalogue_id', '=','gallery_catalogues.id')
        ->where('tb2.language_id', '=', $language_id)
        ->with(['direct_children.languages', 'galleries.languages'])
        ->find($id);
    }
}
