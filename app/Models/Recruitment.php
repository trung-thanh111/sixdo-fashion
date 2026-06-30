<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\QueryScopes;

class Recruitment extends Model
{
    use HasFactory, SoftDeletes, QueryScopes;

    protected $fillable = [
        'image',
        'publish',
        'order',
        'user_id',
        'expiry_date',
    ];

    protected $table = 'recruitments';

    public function languages()
    {
        return $this->belongsToMany(Language::class, 'recruitment_language', 'recruitment_id', 'language_id')
            ->withPivot(
                'name',
                'type',
                'province',
                'canonical',
                'meta_title',
                'meta_keyword',
                'meta_description',
                'description',
                'content'
            )->withTimestamps();
    }
}
