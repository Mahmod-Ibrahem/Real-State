<?php

namespace Modules\Compound\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompoundRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique('compounds', 'name->' . app()->getLocale())->ignore($this->route('compound')),
            ],
            'description' => ['required', 'string'],
            'developer_id' => ['required', 'integer', Rule::exists('developers', 'id')],
            'area_id' => ['required', 'integer', Rule::exists('areas', 'id')],
            'feature_ids' => ['nullable', 'array'],
            'feature_ids.*' => ['integer', Rule::exists('features', 'id')],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,avif', 'max:2048'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['image', 'mimes:jpeg,png,jpg,webp,avif', 'max:4096'],
            'removed_image_ids' => ['nullable', 'array'],
            'removed_image_ids.*' => ['integer'],
        ];
    }
}
