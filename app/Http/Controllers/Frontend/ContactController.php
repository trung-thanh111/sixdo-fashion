<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\FrontendController;
use Illuminate\Http\Request;
use Jenssegers\Agent\Facades\Agent;
use Illuminate\Support\Facades\DB;
use App\Models\Contact;
use App\Services\V1\Core\SlideService;

use App\Services\V1\Core\WidgetService;

class ContactController extends FrontendController
{
    protected $language;
    protected $system;
    protected $widgetService;
    protected $slideService;

    public function __construct(
        WidgetService $widgetService,
        SlideService $slideService
    ){
        $this->widgetService = $widgetService;
        $this->slideService = $slideService;
        parent::__construct(); 
    }


    public function index(Request $request){
        $widgets = $this->widgetService->getWidget([
            ['keyword' => 'showroom-system','object' => true],
            ['keyword' => 'news-outstanding','object' => true],
        ], $this->language);
        $config = $this->config();
        $system = $this->system;
        $seo = [
            'meta_title' => 'Liên Hệ',
            'meta_description' => 'Liên Hệ '.$system['homepage_company'],
            'meta_keyword' => '',
            'meta_image' => '',
            'canonical' => write_url('lien-he')
        ];
        $template = 'frontend.contact.index';
        
        $slides = $this->slideService->getSlide(
            ['banner-lien-he'],
            $this->language
        );
        return view($template, compact(
            'widgets',
            'config',
            'seo',
            'system',
            'slides'
        ));
    }

    public function save(Request $request){
        try {
            DB::beginTransaction();
            $payload = $request->only(['email', 'name', 'phone', 'address', 'message']);
            Contact::create($payload);
            DB::commit();
            return response()->json([
                'message' => 'success',
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        
    }

    public function saveContact(Request $request){
        $rules = [
            'contact_name' => 'required|string|min:3',
            'contact_email' => 'required|email',
            'contact_phone' => 'required|regex:/^[0-9]{9,11}$/',
            'contact_to' => 'required',
            'message' => 'required|string',
        ];

        $messages = [
            'contact_name.required' => 'Vui lòng nhập Họ Tên',
            'contact_name.min' => 'Vui lòng nhập Họ Tên đầy đủ',
            'contact_email.required' => 'Vui lòng nhập Email',
            'contact_email.email' => 'Email không đúng',
            'contact_phone.required' => 'Vui lòng nhập số điện thoại',
            'contact_phone.regex' => 'Số điện thoại không đúng',
            'contact_to.required' => 'Vui lòng chọn bộ phận tiếp nhận',
            'message.required' => 'Vui lòng nhập nội dung liên hệ',
        ];

        $request->validate($rules, $messages);

        try {
            DB::beginTransaction();
            $payload = [
                'name' => $request->input('contact_name'),
                'email' => $request->input('contact_email'),
                'phone' => $request->input('contact_phone'),
                'type' => $request->input('contact_to'),
                'message' => $request->input('message'),
            ];
            
            $title = $request->input('contact_title');
            if (!empty($title)) {
                $payload['message'] = "Tiêu đề: " . $title . "\n\n" . $payload['message'];
            }

            Contact::create($payload);
            DB::commit();
            return redirect()->back()->with('success', 'Gửi đăng ký thành công. Chúng tôi sẽ liên hệ lại trong thời gian sớm nhất');
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
        
    }

    private function config(){
        return [
            'language' => $this->language,
            'css' => [
                'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css'
            ],
            'js' => [
                'backend/library/location.js',
                'frontend/core/library/cart.js',
                'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js',
            ]
        ];
    }

}
