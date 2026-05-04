<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderStatusRequest extends FormRequest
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
                    'office_label'   => 'nullable|string',
                    'seller_label'   => 'nullable|string',
                    'customer_label' => 'nullable|string',
                    'bg_color'       => 'nullable|string',
                    'font_color'     => 'nullable|string',
                    'is_paid'        => 'nullable|string',
                    'is_cash_on'     => 'nullable|string',
                    'is_cancel'      => 'nullable|string',
                    'is_delivered'   => 'nullable|string',
                    'is_processing'  => 'nullable|string',
                    'is_shipping'    => 'nullable|string',
                    'show_for_seller'=> 'nullable|string',
                    'status'         => 'nullable|string'
                ];
                break;

            case 'PATCH':
            case 'PUT':
                return [
                    'office_label' => 'nullable|string',
                    'seller_label' => 'nullable|string',
                    'customer_label' => 'nullable|string',
                    'bg_color' => 'nullable|string',
                    'font_color' => 'nullable|string',
                    'is_paid' => 'nullable|string',
                    'is_cash_on' => 'nullable|string',
                    'is_cancel' => 'nullable|string',
                    'is_delivered' => 'nullable|string',
                    'is_processing' => 'nullable|string',
                    'is_shipping' => 'nullable|string',
                    'show_for_seller' => 'nullable|string',
                    'status' => 'nullable|string'
                ];
                break;
        }
    }
}