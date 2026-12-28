<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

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
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'series_slug'  => filled($this->series_slug) ? Str::slug($this->series_slug) : null,
            'series_order' => filled($this->series_order) ? $this->series_order : null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'        => 'required|string|max:255',
            'content'      => 'required|string',
            'series_slug'  => ['nullable', 'string', 'max:100'],
            'series_order' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'is_published' => 'nullable|boolean',
            // 2048 KB = 2MB لتناسب الحد الافتراضي على سيرفرات cPanel
            'image'        => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    /**
     * Custom validation messages in Arabic.
     */
    public function messages(): array
    {
        return [
            'title.required'       => 'عنوان المقالة مطلوب.',
            'title.max'            => 'عنوان المقالة يجب ألا يتجاوز 255 حرفاً.',
            'content.required'     => 'محتوى المقالة مطلوب.',
            'series_slug.max'      => 'الـ Series Slug يجب ألا يتجاوز 100 حرف.',
            'series_order.integer' => 'ترتيب المقال في السلسلة يجب أن يكون رقماً صحيحاً.',
            'series_order.min'     => 'ترتيب المقال يجب أن يكون 1 على الأقل.',
            'series_order.max'     => 'ترتيب المقال تجاوز الحد المسموح به.',
            'image.image'          => 'الملف المرفوع يجب أن يكون صورة صحيحة.',
            'image.mimes'          => 'صيغة الصورة يجب أن تكون: jpeg, png, jpg, أو webp.',
            'image.max'            => 'حجم الصورة يجب ألا يتجاوز 2 ميجابايت لتناسب إعدادات السيرفر.',
            'image.uploaded'       => 'فشل رفع الصورة؛ غالباً حجمها أكبر من الحد المسموح به على السيرفر (2M).',
        ];
    }
}
