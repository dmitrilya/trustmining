<?php

namespace App\Http\Requests\Banner;

use App\Enums\Banner\BannerGroupFormat;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator as ValidatorInstance;

use App\Enums\PaymentMethod;
use App\Models\Banner\BannerGroup;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Support\Facades\Log;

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
            'starts_at' => ['required', 'date', 'after_or_equal:tomorrow'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:24'],
            'method_id' => ['required', 'integer', Rule::enum(PaymentMethod::class)],

            'images' => ['required', 'array'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function after(): array
    {
        return [
            function (ValidatorInstance $validator) {
                if ($validator->errors()->isNotEmpty()) return;

                $groupId = (int) $this->input('banner_group_id');
                $formats = [];

                foreach (BannerGroupFormat::cases() as $format) {
                    if ($format->groupId() === $groupId) $formats[$format->value] = $format;
                }

                $images = $this->file('images', []);

                foreach ($formats as $formatId => $format) {
                    if (!isset($images[$formatId])) $validator->errors()->add(
                        "images.{$formatId}",
                        __('Upload an image for this format.')
                    );
                }

                foreach ($images as $formatId => $image) {
                    $format = $formats[$formatId] ?? null;

                    if (!$format) {
                        $validator->errors()->add(
                            "images.{$formatId}",
                            __('This format does not belong to the selected ad group.')
                        );

                        continue;
                    }

                    $size = @getimagesize($image->getRealPath());

                    if (!$size || !$size[0] || !$size[1]) {
                        $validator->errors()->add(
                            "images.{$formatId}",
                            __('Unable to determine the image dimensions.')
                        );

                        continue;
                    }

                    $formatAspectHeight = $format->aspectHeight();
                    $formatAspectWidth = $format->aspectWidth();

                    if (abs($size[0] * $formatAspectHeight - $size[1] * $formatAspectWidth) > max($formatAspectHeight, $formatAspectWidth) / min($formatAspectHeight, $formatAspectWidth)) $validator->errors()->add(
                        "images.{$formatId}",
                        sprintf(
                            __('Incorrect image proportions. Required') . ' %s:%s.',
                            $formatAspectWidth,
                            $formatAspectHeight
                        )
                    );
                }
            },
        ];
    }
}
