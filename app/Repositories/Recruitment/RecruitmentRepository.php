<?php

namespace App\Repositories\Recruitment;

use App\Models\Recruitment;
use App\Repositories\BaseRepository;

class RecruitmentRepository extends BaseRepository
{
    protected $model;

    public function __construct(
        Recruitment $model
    ){
        $this->model = $model;
        parent::__construct($model);
    }

    public function getRecruitmentById(int $id = 0, $language_id = 0){
        return $this->model->select([
                'recruitments.id',
                'recruitments.image',
                'recruitments.publish',
                'recruitments.order',
                'recruitments.expiry_date',
                'recruitments.created_at',
                'tb2.name',
                'tb2.type',
                'tb2.province',
                'tb2.description',
                'tb2.content',
                'tb2.meta_title',
                'tb2.meta_keyword',
                'tb2.meta_description',
                'tb2.canonical',
            ]
        )
        ->join('recruitment_language as tb2', 'tb2.recruitment_id', '=','recruitments.id')
        ->where('tb2.language_id', '=', $language_id)
        ->find($id);
    }
}
