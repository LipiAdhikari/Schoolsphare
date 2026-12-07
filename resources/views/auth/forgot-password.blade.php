<x-guest-layout title="Reset your password - SchoolSphere">
    <div>
        <span class="auth-chip">Account recovery</span>

        <h1 class="mt-4 text-[1.75rem] font-bold tracking-tight text-slate-950 sm:text-[1.9rem]">
            Reset your password
        </h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Enter the email address linked to your SchoolSphere account. We'll send you a secure link to choose a new password.
        </p>
    </div>

    <x-auth-session-status :status="session('status')" class="mt-5" />

    <form method="POST" action="{{ route('password.email') }}" data-auth-form class="mt-6 space-y-5" novalidate>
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

        <button type="submit" class="auth-submit" data-auth-submit>
            <svg data-submit-spinner class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
            </svg>
            <span data-submit-label data-loading-label="Sending your reset link...">Send reset link</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
            </svg>
        </button>
    </form>

    <div class="mt-6 flex items-start gap-2.5 rounded-xl border border-slate-200/80 bg-slate-50/80 p-3.5">
        <svg class="mt-0.5 h-4 w-4 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
        </svg>
        <p class="text-[11px] leading-5 text-slate-500">
            For your security, reset links expire after a short time and can only be used once. If you don't see the email, check your spam folder.
        </p>
    </div>

    <div class="mt-6 border-t border-slate-100 pt-5 text-center text-sm text-slate-500">
        Remembered your password?
        <a href="{{ route('login') }}" class="auth-link">Back to sign in</a>
    </div>
</x-guest-layout>
