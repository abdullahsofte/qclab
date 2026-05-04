<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class BlogRequest extends FormRequest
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
            $slugRule = Rule::unique('blogs', 'slug')->whereNot('id',  $this->id)->whereNull('deleted_at');
        else
            $slugRule = Rule::unique('blogs', 'slug')->whereNull('deleted_at');

        switch ($this->method()) {
            case 'POST':
                return [
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    // 'image' => 'nullable|string|max:1000',
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'writer_name' => 'nullable|string|max:250',
                    'segment' => 'nullable|string|max:250',
                    'content' => 'required|string',
                    'type' => 'required|string',

                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'title' => 'nullable|string|max:255',
                    'slug' => ['nullable', 'string', $slugRule],
                    // 'image' => 'nullable|s'type' => 'required|string',tring|max:1000',
                    'meta_title' => 'nullable|string|max:500',
                    'meta_keywords' => 'nullable|string|max:500',
                    'meta_description' => 'nullable|string|max:1000',
                    'writer_name' => 'nullable|string|max:250',
                    'segment ' => 'nullable|string|max:250',
                    'content' => 'required|string',
                    'type' => 'required|string',
                ];
                break;
        }
    }
}
