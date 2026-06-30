<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\QueryScopes;

class Gallery extends Model
{
    use HasFactory, SoftDeletes, QueryScopes;

    protected $fillable = [
        'image',
        'icon',
        'album',
        'publish',
        'follow',
        'order',
        'user_id',
        'gallery_catalogue_id'
    ];

    protected $table = 'galleries';

    protected $with = ['gallery_catalogues'];

    public function languages(){
        return $this->belongsToMany(Language::class, 'gallery_language' , 'gallery_id', 'language_id')
        ->withPivot(
            'name',
            'canonical',
            'meta_title',
            'meta_keyword',
            'meta_description',
            'description',
            'content'
        )->withTimestamps();
    }

    public function gallery_catalogues(){
        return $this->belongsToMany(GalleryCatalogue::class, 'gallery_catalogue_gallery' , 'gallery_id', 'gallery_catalogue_id');
    }
}
