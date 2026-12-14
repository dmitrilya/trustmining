<?php

namespace App\Services;

use App\Enums\FirmwareModeStrainLevel;
use Illuminate\Support\Facades\Cache;

use App\Http\Traits\AdTrait;

use App\Models\Database\AsicModel;
use App\Models\Database\AsicVersion;
use App\Models\Ad\Ad;
use App\Models\Ad\AdCategory;

class CalculatorService
{
    use AdTrait;

    const BASE_MODEL = 'Antminer L9';

    public function getCalculatorData(?AsicModel $asicModel = null, ?AsicVersion $asicVersion = null, bool $isApp = false): array
    {
        $data = Cache::get('optimized_calculator_data');

        $selModel = $asicModel && $asicModel->exists ? $data['m']->where('i', $asicModel->id)->first() : $data['m']->where('n', $this::BASE_MODEL)->first();
        $selVersion = $asicVersion && $asicVersion->exists ? collect($selModel['v'])->where('i', $asicVersion->id)->first() : $selModel['v'][0];

        $firmwares = collect();
        $adFirmwares = Ad::where('ad_category_id', AdCategory::where('name', 'firmwares')->value('id'))->active()
            ->select(['id', 'user_id', 'asic_version_id', 'props'])->with(['user:id,name', 'asicVersion:id,measurement'])->get();

        foreach ($adFirmwares as $firmware) {
            foreach ($firmware->props['Modes'] as $mode) {
                $firmwareModeStrainLevel = FirmwareModeStrainLevel::from($mode['s']);

                $firmwares->push([
                    'i' => $firmware->id,
                    'c' => $firmware->user->name,
                    'h' => (float) $mode['h'],
                    'e' => (float) $mode['e'],
                    'v' => $firmware->asicVersion->id,
                    'm' => $firmware->asicVersion->measurement,
                    's' => $firmwareModeStrainLevel->bg() . ' ' . $firmwareModeStrainLevel->text(),
                    'f' => $firmware->props['Fee (%)'] ?? 0
                ]);
            }
        }

        $result = [
            'rub' => $data['r'],
            'rModel' => $asicModel,
            'rVersion' => $asicVersion,
            'selModel' => $selModel,
            'selVersion' => $selVersion,
            'algorithm' => $data['a'][$selModel['a']],
            'fee' => count($data['a'][$selModel['a']]['p']) ? $data['a'][$selModel['a']]['p'][0]['c'][0]['f'] : 0,
            'firmwares' => $firmwares,
        ];

        if (!$isApp) {
            $params = [
                'model'    => $asicModel ? $selModel['n'] : '',
                'hashrate' => $asicVersion ? $selVersion['h'] : '',
                'unit'     => $asicVersion ? $selVersion['m'] : '',
            ];

            if ($asicModel && $asicVersion) {
                $title = __('meta.calculator.show.title.version', $params);
                $description = __('meta.calculator.show.description.version', $params);
            } elseif ($asicModel) {
                $title = __('meta.calculator.show.title.model', $params);
                $description = __('meta.calculator.show.description.model', $params);
            } else {
                $title = __('meta.calculator.show.title.default');
                $description = __('meta.calculator.show.description.default');
            }

            $ads = Cache::remember(
                'asic_model_ads_' . $selModel['i'],
                now()->endOfDay(),
                fn() => $this->getAds(AdCategory::where('name', 'miners')->value('id'))->where('ads.moderation', false)->where('ads.hidden', false)
                    ->where('asic_models.id', $selModel['i'])->orderByRaw('ads.price = 0')->orderByRaw("ads.price * coin_rates.rate")->limit(9)->get()
            );

            $result = array_merge($result, [
                'coins' => collect($data['a'][$selModel['a']]['p'])->pluck('c')->flatten(1)->pluck('n')->implode(', '),
                'ads' => $ads,
                'difficultyData' => Cache::get('calculator_difficulty_data'),
                'title' => $title,
                'description' => $description
            ]);
        }

        return $result;
    }
}
