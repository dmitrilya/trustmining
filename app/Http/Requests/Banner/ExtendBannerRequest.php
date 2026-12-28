<?php

namespace App\Http\Requests\Banner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

use App\Enums\PaymentMethod;

class ExtendBannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->route('banner')->user_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'duration_months' => ['required', 'integer', 'min:1', 'max:24'],
            'method_id' => ['required', 'integer', Rule::enum(PaymentMethod::class)],
        ];
    }
}
