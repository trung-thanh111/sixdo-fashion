<?php

namespace App\Services\V1\Recruitment;

use App\Services\V1\BaseService;
use App\Repositories\Recruitment\RecruitmentRepository;
use App\Repositories\Core\RouterRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Class RecruitmentService
 * @package App\Services
 */
class RecruitmentService extends BaseService
{
    protected $recruitmentRepository;
    protected $routerRepository;

    public function __construct(
        RecruitmentRepository $recruitmentRepository,
        RouterRepository $routerRepository
    ) {
        $this->recruitmentRepository = $recruitmentRepository;
        $this->routerRepository = $routerRepository;
        $this->controllerName = 'RecruitmentController';
    }

    public function paginate($request, $languageId)
    {
        $perPage = 20;
        $condition = [
            'keyword' => addslashes($request->input('keyword')),
            'publish' => $request->integer('publish'),
            'where' => [
                ['tb2.language_id', '=', $languageId],
            ],
        ];

        $paginationConfig = [
            'path' => 'recruitment/index',
            'groupBy' => $this->paginateSelect()
        ];

        $orderBy = ['recruitments.id', 'DESC'];

        $joins = [
            ['recruitment_language as tb2', 'tb2.recruitment_id', '=', 'recruitments.id'],
        ];

        $recruitments = $this->recruitmentRepository->pagination(
            $this->paginateSelect(),
            $condition,
            $perPage,
            $paginationConfig,
            $orderBy,
            $joins
        );

        return $recruitments;
    }

    public function create($request, $languageId)
    {
        DB::beginTransaction();
        try {
            $recruitment = $this->createRecruitment($request);
            if ($recruitment->id > 0) {
                $this->updateLanguageForRecruitment($recruitment, $request, $languageId);
                $this->createRouter($recruitment, $request, $this->controllerName, $languageId);
            }
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            echo $e->getMessage(); die();
            return false;
        }
    }

    public function update($id, $request, $languageId)
    {
        DB::beginTransaction();
        try {
            $recruitment = $this->recruitmentRepository->findById($id);
            if ($this->uploadRecruitment($recruitment, $request)) {
                $this->updateLanguageForRecruitment($recruitment, $request, $languageId);
                $this->updateRouter($recruitment, $request, $this->controllerName, $languageId);
            }
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            echo $e->getMessage(); die();
            return false;
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $this->recruitmentRepository->delete($id);
            $this->routerRepository->forceDeleteByCondition([
                ['module_id', '=', $id],
                ['controllers', '=', 'App\Http\Controllers\Frontend\RecruitmentController'],
            ]);
            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }

    private function createRecruitment($request)
    {
        $payload = $request->only($this->payload());
        $payload['user_id'] = Auth::id();
        return $this->recruitmentRepository->create($payload);
    }

    private function uploadRecruitment($recruitment, $request)
    {
        $payload = $request->only($this->payload());
        return $this->recruitmentRepository->update($recruitment->id, $payload);
    }

    private function updateLanguageForRecruitment($recruitment, $request, $languageId)
    {
        $payload = $request->only($this->payloadLanguage());
        $payload = $this->formatLanguagePayload($payload, $recruitment->id, $languageId);
        $recruitment->languages()->detach([$languageId, $recruitment->id]);
        return $this->recruitmentRepository->createPivot($recruitment, $payload, 'languages');
    }

    private function formatLanguagePayload($payload, $recruitmentId, $languageId)
    {
        $payload['canonical'] = Str::slug($payload['canonical']);
        $payload['language_id'] = $languageId;
        $payload['recruitment_id'] = $recruitmentId;
        return $payload;
    }

    private function paginateSelect()
    {
        return [
            'recruitments.id',
            'recruitments.publish',
            'recruitments.image',
            'recruitments.order',
            'recruitments.expiry_date',
            'recruitments.created_at',
            'tb2.name',
            'tb2.type',
            'tb2.province',
            'tb2.description',
            'tb2.canonical',
        ];
    }

    private function payload()
    {
        return [
            'publish',
            'image',
            'order',
            'expiry_date',
        ];
    }

    private function payloadLanguage()
    {
        return [
            'name',
            'type',
            'province',
            'description',
            'content',
            'meta_title',
            'meta_keyword',
            'meta_description',
            'canonical',
        ];
    }
}
