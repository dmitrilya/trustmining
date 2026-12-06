<?php

namespace App\Http\Requests\Banner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'banner_group_id' => ['required', 'integer', Rule::exists('banner_groups', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:255'],
            'starts_at' => ['required', 'date', 'after_or_equal:today'],
            'months' => ['required', 'integer', 'min:1', 'max:24'],
            'method' => ['required', Rule::in(['card', 'qr', 'invoice'])],
            'images' => ['required', 'array'],
            'images.mobile' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'images.tablet' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'images.desktop' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }
}
