<?php

namespace App\Services\V1\Core;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\V1\BaseService;
use App\Repositories\Core\DistributionRepository;

class DistributionService extends BaseService
{
    protected $distributionRepository;

    public function __construct(
        DistributionRepository $distributionRepository
    ){
        $this->distributionRepository = $distributionRepository;
    }

    public function paginate($request){
        $condition = [
            'keyword' => addslashes($request->input('keyword')),
            'publish' => $request->integer('publish')
        ];
        $perPage = $request->integer('perpage') ?: 20;
        $distributions = $this->distributionRepository->distributionPagination(
            $this->paginateSelect(), 
            $condition, 
            $perPage, 
            ['path' => 'distribution/index'], 
        );
        return $distributions;
    }

    public function create($request){
        DB::beginTransaction();
        try{
            $payload = $request->except(['_token','send']);
            if (empty($payload['email'])) {
                $payload['email'] = Str::slug($payload['name']) . '-' . rand(1000, 9999) . '@sixdo.vn';
            }
            $distribution = $this->distributionRepository->create($payload);
            DB::commit();
            return true;
        }catch(\Exception $e ){
            DB::rollBack();
            echo $e->getMessage();die();
            return false;
        }
    }

    public function update($id, $request){
        DB::beginTransaction();
        try{
            $payload = $request->except(['_token','send']);
            if (empty($payload['email'])) {
                $payload['email'] = Str::slug($payload['name']) . '-' . $id . '@sixdo.vn';
            }
            $distribution = $this->distributionRepository->update($id, $payload);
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
            $this->distributionRepository->delete($id);
            DB::commit();
            return true;
        }catch(\Exception $e ){
            DB::rollBack();
            echo $e->getMessage();die();
            return false;
        }
    }

    private function paginateSelect(){
        return [
            'id',
            'name',
            'phone',
            'email',
            'address',
            'map',
            'lat',
            'lng',
            'province_id',
            'district_id',
            'publish'
        ];
    }
}
