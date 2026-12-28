<div x-data="{
    show: false,
    fullHeight: '86px'
}" class="ql-snow">
    <h2 class="font-extrabold tracking-tight text-slate-800 dark:text-slate-200">
        {{ __('Description') }}</h2>

    <div itemprop="description" style="max-height: 86px" :style="show ? 'max-height: ' + fullHeight : 'max-height: 86px'" x-ref="content"
        class="ql-editor overflow-hidden! mt-5 text-xxs xxs:text-xs sm:text-sm text-slate-600 dark:text-slate-400 transition-[max-height] duration-500 ease-in-out will-change-[max-height] transform-gpu">
        <p>
            {!! __('descriptions.genset.text_p1', ['model' => $model->name, 'brand' => $brand->name, 'country' => __($brand->country)]) !!}
        </p>
        <p><br></p>
        <h2>{{ __('descriptions.genset.h2_specs') }}</h2>
        <p>{!! __('descriptions.genset.text_specs_p1', ['model' => $model->name]) !!}</p>
        <p><br></p>
        <ol>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span
                    class="ql-color-secondary-text-color"><b>{{ __('descriptions.genset.labels.max_power') }}</b></span>
                {!! __('descriptions.genset.specs.max_power', ['power' => $model->max_power, 'unit' => __('kW·h')]) !!}
            </li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span
                    class="ql-color-secondary-text-color"><b>{{ __('descriptions.genset.labels.phases') }}</b></span>
                {!! __('descriptions.genset.specs.phases', ['phases' => $model->phases]) !!}
            </li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span
                    class="ql-color-secondary-text-color"><b>{{ __('descriptions.genset.labels.economy') }}</b></span>
                {!! __('descriptions.genset.specs.economy', ['consumption' => $model->fuel_consumption]) !!}
            </li>
        </ol>
        <p><br></p>
        <h2>{{ __('descriptions.genset.h2_engine') }}</h2>
        <p>
            {!! __('descriptions.genset.text_engine_p1', [
                'model' => $model->gpuEngineModel->name,
                'brand' => $model->gpuEngineModel->gpuEngineBrand->name,
                'country' => $model->gpuEngineModel->gpuEngineBrand->country,
            ]) !!}
        </p>
        <p><br></p>
        <h3>{{ __('descriptions.genset.h3_engine_title') }}</h3>
        <ol>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span
                    class="ql-color-secondary-text-color"><b>{{ __('descriptions.genset.labels.volume') }}</b></span>
                {!! __('descriptions.genset.engine_specs.volume', ['volume' => $model->gpuEngineModel->volume]) !!}
            </li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span
                    class="ql-color-secondary-text-color"><b>{{ __('descriptions.genset.labels.configuration') }}</b></span>
                {!! __('descriptions.genset.engine_specs.cylinders', ['cylinders' => $model->gpuEngineModel->cylinders]) !!}
            </li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span
                    class="ql-color-secondary-text-color"><b>{{ __('descriptions.genset.labels.speed') }}</b></span>
                {!! __('descriptions.genset.engine_specs.rpm', ['rpm' => $model->gpuEngineModel->rpm]) !!}
            </li>
        </ol>
        <p><br></p>
        <h2>{!! __('descriptions.genset.h2_advantages', ['brand' => $brand->name]) !!}</h2>
        <p><br></p>
        <ol>
            <li data-list="ordered"><span class="ql-ui" contenteditable="false"></span><span class="ql-color-secondary-text-color">{!! __('descriptions.genset.advantages.cost') !!}
            </li>
            <li data-list="ordered"><span class="ql-ui" contenteditable="false"></span><span class="ql-color-secondary-text-color">{!! __('descriptions.genset.advantages.ecology', ['brand' => $model->gpuEngineModel->gpuEngineBrand->name]) !!}
            </li>
            <li data-list="ordered"><span class="ql-ui" contenteditable="false"></span><span class="ql-color-secondary-text-color">{!! __('descriptions.genset.advantages.cogen', ['model' => $model->name]) !!}
            </li>
            <li data-list="ordered"><span class="ql-ui" contenteditable="false"></span><span class="ql-color-secondary-text-color">{!! __('descriptions.genset.advantages.durability', ['country' => $brand->country]) !!}
            </li>
        </ol>
        <p><br></p>
        <h2>{{ __('descriptions.genset.h2_safety') }}</h2>
        <p>{{ __('descriptions.genset.text_safety') }}</p>
        <p><br></p>
        <h2>{{ __('descriptions.genset.h2_usage') }}</h2>
        <p>{!! __('descriptions.genset.text_usage', ['power' => $model->max_power, 'unit' => __('kW·h'), 'engine_model' => $model->gpuEngineModel->name]) !!}</p>
        <ol>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>{{ __('descriptions.genset.usage_list.f1') }}</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>{{ __('descriptions.genset.usage_list.f2') }}</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>{{ __('descriptions.genset.usage_list.f3') }}</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>{{ __('descriptions.genset.usage_list.f4') }}</li>
        </ol>
        <p><br></p>
        <h2>{{ __('descriptions.genset.h2_summary') }}</h2>
        <p><br></p>
        <p>{!! __('descriptions.genset.text_summary', ['brand' => $brand->name, 'model' => $model->name]) !!}</p>
    </div>

    <button @click="fullHeight = $refs.content.scrollHeight + 'px'; $nextTick(() => { show = !show })"
        class="mt-2 block w-fit ml-auto text-xs xs:text-sm text-indigo-500 hover:text-indigo-600">
        <span x-text="!show ? '{{ __('Show all') }}' : '{{ __('Hide') }}'"></span>
    </button>
</div>
