<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderStatusLogRequest extends FormRequest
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
        switch ($this->method()) {
            case 'POST':
                return [
                    'order_id' => 'nullable|numeric',
                    'order_status_id' => 'nullable|numeric',
                    'note' => 'nullable|string|max:500',
                    'track_url' => 'nullable|string|max:500'
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'order_id' => 'nullable|numeric',
                    'order_status_id' => 'nullable|numeric',
                    'note' => 'nullable|string|max:500',
                    'track_url' => 'nullable|string|max:500'
                ];
                break;
        }
    }
}
