<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class IndustryRequest extends FormRequest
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
         if (isset($this->id)) {
            $slugRule = Rule::unique('industries', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        } else {
            $slugRule = Rule::unique('industries', 'slug')->whereNull('deleted_at');
        }
        switch ($this->method()) {
            case 'POST':
                return [
                    'title' => 'nullable|string|max:255',
                    'category_id' => 'nullable',
                    'slug' => ['nullable', 'string', $slugRule],
                    'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'short_description' => 'nullable|string',
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'title' => 'nullable|string|max:255',
                    'category_id' => 'nullable',
                    'slug' => ['nullable', 'string', $slugRule],
                    'image' => 'nullable|file|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'short_description' => 'nullable|string',
                ];
                break;
        }
    }
}
