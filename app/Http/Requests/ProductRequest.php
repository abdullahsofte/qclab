<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {

        if (isset($this->id))
            $slugRule = Rule::unique('products', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('products', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'unit_id' => "nullable",
                    'category_id' => "nullable",
                    'sub_category_id' => "nullable|numeric",
                    'child_category_id' => "nullable|numeric",
                    'purchase_rate' => "nullable|numeric",
                    'sell_rate' => "nullable|numeric",
                    'quantity' => "nullable|numeric",
                    'brand_id' => "nullable",
                    'item_id' => "nullable",
                    'name' => "required|string",
                    'thumbnail' => "required",
                    'images' => "nullable",
                    'meta_description' => "required|string",
                    'short_description' => "nullable|string",
                    'meta_title' => "required|string",
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_key' => "required|string",
                    'is_special' => 'nullable|string',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'unit_id' => "nullable",
                    'category_id' => "required",
                    'sub_category_id' => "nullable|numeric",
                    'child_category_id' => "nullable|numeric",
                    'purchase_rate' => "nullable|numeric",
                    'sell_rate' => "nullable|numeric",
                    'quantity' => "nullable|numeric",
                    'brand_id' => "nullable",
                    'item_id' => "nullable",
                    'name' => "required|string",
                    'thumbnail' => "nullable",
                    'images' => "nullable",
                    'meta_description' => "required|string",
                    'short_description' => "nullable|string",
                    'meta_title' => "nullable|string",
                    'slug' => "nullable|string",
                    'meta_key' => "nullable|string",
                    'is_special' => 'nullable|string',
                ];
                break;
        }
    }
}
