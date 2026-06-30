<?php

namespace App\Http\Requests\Gallery;

use Illuminate\Foundation\Http\FormRequest;
use App\Rules\CheckGalleryCatalogueChildrenRule;

class DeleteGalleryCatalogueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');
        return [
            'name' => [
               new CheckGalleryCatalogueChildrenRule($id)
            ],
        ];
    }
}
