<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CatalogRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'object_name' => '',
            'name' => '',
            'category_id' => '',
            'sort_price' => '',
            'age_limit' => '',
            'brand' => '',
            'number_of_seats' => '',
            'difficulty' => '',
        ];
    }
}
