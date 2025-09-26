<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreAuthorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'category_ids' => 'required|array',
            'name' => 'required|string',
            'email' => 'required|email',
            'phone_number' => 'required|numeric',
        ];

        if ($this->route()->getName() == 'admin.author.store') {
            $rules['password'] = 'required|string|confirmed';
            $rules['address'] = 'required|string';
            $rules['postal_code'] = 'required|numeric';
        }/*  else if ($this->route()->getName() == 'admin.author.update') {
            $rules['password'] = 'string|confirmed';
        } */

        return $rules;
    }
}
