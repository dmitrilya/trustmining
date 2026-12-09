<x-guest-layout :title="__('meta.auth.verify_email.title')" :description="__('meta.auth.verify_email.title')" noindex="true">
    <div class="mb-4 text-sm text-slate-600 dark:text-slate-400">
        {{ __("Before continuing, you'll need to confirm your email address by clicking the link we just sent you. If you haven't received the email, we'll be happy to send you another one.") }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-sm text-green-600 dark:text-green-400">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-buttons.primary-button>
                    {{ __('Resend Verification Email') }}
                </x-buttons.primary-button>
            </div>
        </form>

        <form class="mt-3 sm:mt-4" method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="block ml-auto underline text-sm text-slate-600 dark:text-slate-400 hover:text-slate-800 dark:hover:text-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-slate-800">
                {{ __('Logout') }}
            </button>
        </form>
    </div>
</x-guest-layout>
