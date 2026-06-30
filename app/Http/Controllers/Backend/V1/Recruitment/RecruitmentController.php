<?php

namespace App\Http\Controllers\Backend\V1\Recruitment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\V1\Recruitment\RecruitmentService;
use App\Repositories\Recruitment\RecruitmentRepository;
use App\Http\Requests\Recruitment\StoreRecruitmentRequest;
use App\Http\Requests\Recruitment\UpdateRecruitmentRequest;
use App\Models\Language;

class RecruitmentController extends Controller
{
    protected $recruitmentService;
    protected $recruitmentRepository;
    protected $language;

    public function __construct(
        RecruitmentService $recruitmentService,
        RecruitmentRepository $recruitmentRepository
    ) {
        $this->middleware(function ($request, $next) {
            $locale = app()->getLocale(); // vn en cn
            $language = Language::where('canonical', $locale)->first();
            $this->language = $language->id;
            return $next($request);
        });

        $this->recruitmentService = $recruitmentService;
        $this->recruitmentRepository = $recruitmentRepository;
    }

    public function index(Request $request)
    {
        $this->authorize('modules', 'recruitment.index');
        $recruitments = $this->recruitmentService->paginate($request, $this->language);
        $config = [
            'extendJs' => true,
            'model' => 'Recruitment'
        ];
        $config['seo'] = __('messages.recruitment');
        $template = 'backend.recruitment.index';
        return view('backend.dashboard.layout', compact(
            'template',
            'config',
            'recruitments'
        ));
    }

    public function create()
    {
        $this->authorize('modules', 'recruitment.create');
        $config = $this->configData();
        $config['seo'] = __('messages.recruitment');
        $config['method'] = 'create';
        $template = 'backend.recruitment.store';
        return view('backend.dashboard.layout', compact(
            'template',
            'config'
        ));
    }

    public function store(StoreRecruitmentRequest $request)
    {
        $success = $this->recruitmentService->create($request, $this->language);

        if ($success) {
            if ($request->input('send') == 'send_and_stay') {
                return redirect()->back()->with('success', 'Thêm mới bản ghi thành công');
            }
            return redirect()->route('recruitment.index')->with('success', 'Thêm mới bản ghi thành công');
        }
        return redirect()->back()->with('error', 'Thêm mới bản ghi không thành công. Hãy thử lại');
    }

    public function edit($id)
    {
        $this->authorize('modules', 'recruitment.update');
        $recruitment = $this->recruitmentRepository->getRecruitmentById($id, $this->language);
        $config = $this->configData();
        $config['seo'] = __('messages.recruitment');
        $config['method'] = 'edit';
        $template = 'backend.recruitment.store';
        return view('backend.dashboard.layout', compact(
            'template',
            'config',
            'recruitment'
        ));
    }

    public function update($id, UpdateRecruitmentRequest $request)
    {
        $queryString = base64_decode($request->getQueryString());

        if ($this->recruitmentService->update($id, $request, $this->language)) {
            if ($request->input('send') == 'send_and_stay') {
                return redirect()
                    ->route('recruitment.edit', [$id, 'query' => base64_encode($queryString)])
                    ->with('success', 'Cập nhật bản ghi thành công');
            }

            return redirect()
                ->route('recruitment.index', $queryString)
                ->with('success', 'Cập nhật bản ghi thành công');
        }

        return redirect()
            ->back()
            ->with('error', 'Cập nhật bản ghi không thành công. Hãy thử lại');
    }

    public function delete($id)
    {
        $this->authorize('modules', 'recruitment.destroy');
        $config['seo'] = __('messages.recruitment');
        $recruitment = $this->recruitmentRepository->getRecruitmentById($id, $this->language);
        $template = 'backend.recruitment.delete';
        return view('backend.dashboard.layout', compact(
            'template',
            'recruitment',
            'config'
        ));
    }

    public function destroy($id)
    {
        if ($this->recruitmentService->destroy($id)) {
            return redirect()->route('recruitment.index')->with('success', 'Xóa bản ghi thành công');
        }
        return redirect()->route('recruitment.index')->with('error', 'Xóa bản ghi không thành công. Hãy thử lại');
    }

    private function configData()
    {
        return [
            'extendJs' => true
        ];
    }
}
