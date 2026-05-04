<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class IndustriesCategoryRequest extends FormRequest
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
            $slugRule = Rule::unique('industry_categories', 'slug')->whereNot('id', $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('industry_categories', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'image' => "image",
                    'name' => "required|string",
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_keywords' => "string",
                    'meta_description' => "required|string",
                    'meta_title' => "string",
                    'tagline' => "nullable|string",
                    'description' => "nullable|string",
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'image' => "image",
                    'name' => "required|string",
                    'slug' => ['nullable', 'string', $slugRule],
                    'meta_keywords' => "string",
                    'meta_description' => "required|string",
                    'meta_title' => "string",
                    'tagline' => "nullable|string",
                    'description' => "nullable|string",
                ];
                break;
        }
    }
}
