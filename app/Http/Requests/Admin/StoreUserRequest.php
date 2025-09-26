<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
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
            'name' => 'required|string',
            'phone_number' => 'required|numeric'
        ];

        if ($this->route()->getName() == 'admin.user.store') {
            $rules['password'] = 'required|string|confirmed';
            $rules['email'] = [
                'required',
                'email',
            ];
        }

        if ($this->route()->getName() == 'admin.user.update') {
            $user_id = $this->route('user_id');
            // pr($user_id, 1);
            $rules['email'] = [
                'required',
                'email',
                Rule::unique('users')->where(function ($query) use ($user_id) {
                    return $query->where('id', '!=', $user_id);
                }),
            ];
        }

        return $rules;
    }
}
