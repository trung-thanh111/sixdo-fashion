<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryLanguage extends Model
{
    use HasFactory;

    protected $table = 'gallery_language';

    public function galleries(){
        return $this->belongsTo(Gallery::class, 'gallery_id', 'id');
    }
}
