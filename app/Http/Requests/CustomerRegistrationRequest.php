<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CustomerRegistrationRequest extends FormRequest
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
                    'name' => 'required|string',
                    'email' => 'required_without_all:phone|email|unique:customers,email',
                    'phone' => 'required_without_all:email|numeric',
                    'password' => 'required|string|confirmed',
                    'dob' => 'nullable|date',
                    'photo' => 'image',
                ];
                break;

            case 'PUT':
            case 'PATCH':
                $userId = $this->route('user'); // Assuming you are passing the user ID through the route
                return [
                    'name' => 'required|string',
                    'email' => [
                        'required_without_all:phone',
                        'email',
                        Rule::unique('users', 'email')->ignore($userId),
                    ],
                    'phone' => 'required_without_all:email|numeric',
                    'password' => 'nullable|string|confirmed',
                    'dob' => 'nullable|date',
                    'photo' => 'nullable|image',
                ];
                break;

            default:
                return [];
                break;
        }
    }
}
