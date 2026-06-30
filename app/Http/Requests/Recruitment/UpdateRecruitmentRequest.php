<?php

namespace App\Http\Requests\Recruitment;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRecruitmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required',
            'canonical' => 'required|unique:routers,canonical, ' . $this->id . ',module_id',
            'type' => 'required',
            'province' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Bạn chưa nhập vào vị trí tuyển dụng.',
            'canonical.required' => 'Bạn chưa nhập vào ô đường dẫn.',
            'canonical.unique' => 'Đường dẫn đã tồn tại, hãy chọn đường dẫn khác.',
            'type.required' => 'Bạn chưa nhập/chọn loại hình công việc.',
            'province.required' => 'Bạn chưa nhập/chọn tỉnh thành.',
        ];
    }
}
