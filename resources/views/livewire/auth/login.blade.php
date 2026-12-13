<x-layouts::auth :title="__('Log in')">
    <div class="flex flex-col gap-2.5">
        <x-ui.logo :height="22" class="self-start" />

        <h1 class="m-0 font-display text-[2.75rem] font-normal uppercase leading-none tracking-[0.01em] text-ink lg:text-[3.25rem]">
            {{ __('Log in') }}
            <x-ui.script class="text-[2.5rem] lg:text-[3rem]">{{ __('welcome back') }}</x-ui.script>
        </h1>
    </div>

    <x-auth-session-status :status="session('status')" />

    <x-passkey-verify />

    <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-[18px]">
        @csrf

        <x-auth.field
            name="email"
            type="email"
            icon="mail"
            :label="__('Email')"
            :value="old('email')"
            required
            autofocus
            autocomplete="username"
        />

        <x-auth.field
            name="password"
            type="password"
            icon="lock"
            :label="__('Password')"
            required
            autocomplete="current-password"
        />

        <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="inline-flex min-h-[44px] cursor-pointer items-center gap-2.5 text-sm">
                <input
                    type="checkbox"
                    name="remember"
                    value="1"
                    @checked(old('remember'))
                    class="size-5 accent-crimson"
                >
                {{ __('Remember me') }}
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" wire:navigate class="inline-flex min-h-[44px] items-center text-sm font-semibold text-ink underline-offset-[3px] hover:underline">
                    {{ __('Forgot password?') }}
                </a>
            @endif
        </div>

        <button
            type="submit"
            data-test="login-button"
            class="min-h-[52px] cursor-pointer rounded-full border-0 bg-orange font-sans text-[1.0625rem] font-bold text-on-orange"
        >
            {{ __('Log in') }}
        </button>
    </form>

    <a href="{{ route('home') }}" wire:navigate class="inline-flex min-h-[44px] items-center self-center text-sm text-muted no-underline hover:text-ink">
        &larr; {{ __('Back to site') }}
    </a>
</x-layouts::auth>
