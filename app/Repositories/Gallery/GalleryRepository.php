<?php

namespace App\Repositories\Gallery;

use App\Models\Gallery;
use App\Repositories\BaseRepository;

class GalleryRepository extends BaseRepository
{
    protected $model;

    public function __construct(
        Gallery $model
    ){
        $this->model = $model;
        parent::__construct($model);
    }

    public function getGalleryById(int $id = 0, $language_id = 0){
        return $this->model->select([
                'galleries.id',
                'galleries.gallery_catalogue_id',
                'galleries.image',
                'galleries.icon',
                'galleries.album',
                'galleries.publish',
                'galleries.follow',
                'galleries.created_at',
                'tb2.name',
                'tb2.description',
                'tb2.content',
                'tb2.meta_title',
                'tb2.meta_keyword',
                'tb2.meta_description',
                'tb2.canonical',
            ]
        )
        ->join('gallery_language as tb2', 'tb2.gallery_id', '=','galleries.id')
        ->with('gallery_catalogues')
        ->where('tb2.language_id', '=', $language_id)
        ->find($id);
    }
}
