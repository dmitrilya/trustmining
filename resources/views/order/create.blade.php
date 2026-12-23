<x-home-layout :title="__('meta.order.create.title')" :description="__('meta.order.create.description')" :header="__('Top up your balance')">
    <x-block.big-card>
        <form method="post" action="{{ route('order.store') }}" class="space-y-4 sm:space-y-6">
            @csrf

            <div>
                <x-inputs.input-label for="amount" :value="__('Amount')" />
                <x-inputs.text-input id="amount" name="amount" type="number" min="100" :value="$user->tariff ? $user->tariff->price * 30 : 100" autocomplete="off" required />
                <x-inputs.input-error :messages="$errors->get('amount')" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4">
                @foreach ($payments as $payment)
                    <div>
                        <input class="sr-only peer" type="radio" name="method_id" id="method_{{ $payment->value }}" value="{{ $payment->value }}" required
                            @checked($loop->first)>

                        <x-block.card
                            class="w-full group hover:shadow-lg peer-checked:shadow-lg text-slate-800 dark:text-slate-200 peer-checked:text-indigo-600 dark:peer-checked:text-emerald-400">
                            <label for="method_{{ $payment->value }}" class="cursor-pointer flex flex-col items-center w-full h-full">
                                <div class="h-6 sm:h-8 text-slate-800 dark:text-slate-200">@include($payment->icon())</div>
                                <div class="mt-2 text-sm sm:text-base font-black">{{ $payment->label() }}</div>
                                <div class="mt-1 text-xs text-center">{{ $payment->description() }}</div>
                            </label>
                        </x-block.card>
                    </div>
                @endforeach
            </div>

            <x-buttons.primary-button class="block w-full sm:w-max ml-auto">{{ __('Top up') }}</x-buttons.primary-button>
        </form>
    </x-block.big-card>
</x-home-layout>
