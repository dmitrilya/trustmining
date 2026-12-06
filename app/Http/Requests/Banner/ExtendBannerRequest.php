<?php

namespace App\Http\Requests\Banner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExtendBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->route('banner')->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'months' => ['required', 'integer', 'min:1', 'max:24',],
            'method' => ['required', Rule::in(['card', 'qr', 'invoice']),],
        ];
    }
}
