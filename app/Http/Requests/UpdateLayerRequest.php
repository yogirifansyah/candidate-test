<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLayerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'layer_order' => 'sometimes|required|integer|min:1',
            'thickness'   => 'sometimes|required|numeric|min:0',
            'width'       => 'sometimes|required|numeric|min:0',
            'angle'       => 'sometimes|required|numeric',
        ];
    }
}