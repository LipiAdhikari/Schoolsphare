<x-guest-layout title="Sign in - SchoolSphere">
    <div>
        <span class="auth-chip">Sign in</span>

        <h1 class="mt-4 text-[1.75rem] font-bold tracking-tight text-slate-950 sm:text-[1.9rem]">
            Welcome back
        </h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Sign in to your SchoolSphere workspace. One login for administrators, teachers, students and guardians - your dashboard adapts to your role.
        </p>
    </div>

    <x-auth-session-status :status="session('status')" class="mt-5" />

    <form method="POST" action="{{ route('login') }}" data-auth-form class="mt-6 space-y-5" novalidate>
        @csrf

        {{-- Email address --}}
        <div>
            <label for="email" class="auth-label">Email address</label>
            <div class="relative">
                <svg class="auth-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                </svg>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="auth-input auth-input--icon"
                    placeholder="you@school.edu"
                    required
                    autofocus
                    autocomplete="username"
                    inputmode="email"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
            </div>
            @error('email')
                <p id="email-error" class="mt-1.5 flex items-start gap-1.5 text-xs font-medium text-rose-600">
                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="auth-label">Password</label>
            <div class="relative">
                <svg class="auth-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="auth-input auth-input--icon auth-input--action"
                    placeholder="Enter your password"
                    required
                    autocomplete="current-password"
                    @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                >
                <button type="button" class="auth-visibility" data-password-toggle data-target="password" aria-label="Show password" aria-pressed="false">
                    <svg data-eye class="h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    </svg>
                    <svg data-eye-off class="hidden h-[18px] w-[18px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                    </svg>
                </button>
            </div>
            @error('password')
                <p id="password-error" class="mt-1.5 flex items-start gap-1.5 text-xs font-medium text-rose-600">
                    <svg class="mt-0.5 h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" /></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>

        {{-- Remember me / forgot password --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <label for="remember_me" class="inline-flex min-h-11 cursor-pointer items-center gap-2.5">
                <input id="remember_me" type="checkbox" name="remember" class="auth-checkbox">
                <span class="text-sm text-slate-600">Remember me</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="auth-link inline-flex min-h-11 items-center text-sm">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="auth-submit" data-auth-submit>
            <svg data-submit-spinner class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
            </svg>
            <span data-submit-label data-loading-label="Signing you in...">Sign in</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </button>
    </form>

    <div class="mt-7 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
        <p>School accounts are provided by the school administrator.</p>
        <p class="mt-1 text-[11px] leading-5 text-slate-400">
            Contact your school administrator if you need portal access.
        </p>
    </div>
</x-guest-layout>
