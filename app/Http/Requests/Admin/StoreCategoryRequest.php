<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreCategoryRequest extends FormRequest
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
        if ($this->route()->getName() == 'admin.category.update') {
            $category_id = $this->route('author_category_id');

            return [
                'name' => [
                    'required',
                    Rule::unique('categories', 'name')
                        ->ignore($category_id)
                        ->whereNull('deleted_at')
                ],
            ];
        } else {
            return [
                'name' => [
                    'required',
                    Rule::unique('categories', 'name')
                        ->whereNull('deleted_at')
                ],
            ];
        }
    }
}
