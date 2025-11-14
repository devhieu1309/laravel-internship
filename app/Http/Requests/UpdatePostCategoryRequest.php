<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('post_categories', 'slug')->ignore($this->post_category),
            ],
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:2048',
            'parent_id' => [
                'nullable',
                'different:id',
                'exists:post_categories,id',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên danh mục không được để trống.',
            'slug.required' => 'Đường dẫn không được để trống.',
            'slug.alpha_dash' => 'Đường dẫn chỉ được chứa chữ cái, số, gạch ngang.',
            'slug.unique' => 'Đường dẫn đã tồn tại.',
            'parent_id.exists' => 'Danh mục cha không hợp lệ.',
            'thumbnail.image' => 'Ảnh đại diện phải là hình ảnh hợp lệ.',
            'thumbnail.max' => 'Ảnh đại diện tối đa 2MB.',
        ];
    }
}

