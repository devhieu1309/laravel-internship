<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255|min:3',
            'slug' => [
                'required',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('posts', 'slug')->ignore($this->post),
            ],
            'post_category_id' => 'required|exists:post_categories,id',
            'thumbnail' => 'nullable|image|max:2048',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string|min:20',
            'author' => 'required|string|max:100|min:2',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Tiêu đề bài viết không được để trống.',
            'title.string' => 'Tiêu đề bài viết phải là chuỗi ký tự.',
            'title.min' => 'Tiêu đề bài viết phải có ít nhất 3 ký tự.',
            'title.max' => 'Tiêu đề bài viết không được vượt quá 255 ký tự.',

            'slug.required' => 'Đường dẫn không được để trống.',
            'slug.alpha_dash' => 'Đường dẫn chỉ được chứa chữ cái, số và gạch ngang.',
            'slug.unique' => 'Đường dẫn đã tồn tại.',

            'post_category_id.required' => 'Vui lòng chọn danh mục bài viết.',
            'post_category_id.exists' => 'Danh mục bài viết không hợp lệ.',

            'thumbnail.image' => 'Ảnh đại diện phải là hình hợp lệ.',
            'thumbnail.max' => 'Ảnh đại diện tối đa 2MB.',

            'content.required' => 'Nội dung bài viết không được để trống.',
            'content.string' => 'Nội dung bài viết phải là chuỗi ký tự.',
            'content.min' => 'Nội dung bài viết phải có ít nhất 20 ký tự.',

            'author.required' => 'Tên tác giả không được để trống.',
            'author.string' => 'Tên tác giả phải là chuỗi ký tự.',
            'author.min' => 'Tên tác giả phải có ít nhất 2 ký tự.',
            'author.max' => 'Tên tác giả không được vượt quá 100 ký tự.',
        ];
    }
}
