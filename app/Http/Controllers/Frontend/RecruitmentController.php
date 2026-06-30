<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendController;
use App\Models\Recruitment;
use Illuminate\Http\Request;

class RecruitmentController extends FrontendController
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index($id = null, $request = null)
    {
        $request = $request ?? request();
        if ($id !== null && is_numeric($id)) {
            return $this->detail($id, $request);
        }

        $config = $this->config();
        $system = $this->system;

        // Fetch all active recruitments for extraction of unique types and provinces
        $allRecs = Recruitment::where('publish', 2)
            ->whereHas('languages', function ($q) {
                $q->where('language_id', $this->language);
            })
            ->with(['languages' => function ($q) {
                $q->where('language_id', $this->language);
            }])->get();

        $provinces = $allRecs->map(function ($r) {
            return $r->languages->first()->pivot->province ?? null;
        })->filter()->unique()->values()->toArray();

        $types = $allRecs->map(function ($r) {
            return $r->languages->first()->pivot->type ?? null;
        })->filter()->unique()->values()->toArray();

        // Build query for active recruitments
        $query = Recruitment::where('publish', 2)
            ->whereHas('languages', function ($q) use ($request) {
                $q->where('language_id', $this->language);
                if ($request->filled('keyword')) {
                    $q->where('name', 'like', '%' . $request->input('keyword') . '%');
                }
                if ($request->filled('province')) {
                    $q->where('province', '=', $request->input('province'));
                }
                if ($request->filled('type')) {
                    $q->where('type', '=', $request->input('type'));
                }
            })
            ->with(['languages' => function ($q) {
                $q->where('language_id', $this->language);
            }]);

        $recruitments = $query->orderBy('order', 'desc')->orderBy('id', 'desc')->paginate(10);

        $seo = [
            'meta_title' => 'Tuyển dụng | SIXDO',
            'meta_keyword' => $this->system['seo_meta_keyword'] ?? '',
            'meta_description' => $this->system['seo_meta_description'] ?? '',
            'meta_image' => $this->system['seo_meta_images'] ?? '',
            'canonical' => write_url('tuyen-dung'),
        ];

        $template = 'frontend.recruitment.index';
        return view($template, compact(
            'config',
            'seo',
            'system',
            'recruitments',
            'provinces',
            'types'
        ));
    }

    public function detail($id, $request = null)
    {
        $request = $request ?? request();
        $config = $this->config();
        $system = $this->system;

        $recruitment = Recruitment::where('publish', 2)
            ->whereHas('languages', function ($q) {
                $q->where('language_id', $this->language);
            })
            ->with(['languages' => function ($q) {
                $q->where('language_id', $this->language);
            }])
            ->findOrFail($id);

        $lang = $recruitment->languages->first()->pivot;

        $seo = [
            'meta_title' => ($lang->meta_title ?: $lang->name) . ' | Tuyển dụng SIXDO',
            'meta_keyword' => $lang->meta_keyword ?: '',
            'meta_description' => $lang->meta_description ?: strip_tags($lang->description),
            'meta_image' => $recruitment->image ?: ($this->system['seo_meta_images'] ?? ''),
            'canonical' => write_url($lang->canonical),
        ];

        $template = 'frontend.recruitment.detail';
        return view($template, compact(
            'config',
            'seo',
            'system',
            'recruitment'
        ));
    }

    private function config()
    {
        return [
            'language' => $this->language,
            'css' => [
                '__frontend/resources/style.css'
            ],
            'js' => []
        ];
    }
}
