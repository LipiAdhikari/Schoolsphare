<x-guest-layout title="Verify your email - SchoolSphere">
    <div>
        <span class="auth-chip">One more step</span>

        <h1 class="mt-4 text-[1.75rem] font-bold tracking-tight text-slate-950 sm:text-[1.9rem]">
            Verify your email
        </h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            Thanks for signing up. Click the verification link we emailed you to finish setting up your account.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mt-5 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-3.5 text-sm text-emerald-800" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
            </svg>
            <p class="leading-5">{{ __('A new verification link has been sent to the email address you provided during registration.') }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" data-auth-form class="mt-6">
        @csrf

        <button type="submit" class="auth-submit" data-auth-submit>
            <svg data-submit-spinner class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v4a4 4 0 0 0-4 4H4Z"></path>
            </svg>
            <span data-submit-label data-loading-label="Sending a new link...">Resend verification email</span>
        </button>
    </form>

    <form method="POST" action="{{ route('logout') }}" class="mt-6 border-t border-slate-100 pt-5 text-center">
        @csrf

        <button type="submit" class="auth-link inline-flex min-h-11 items-center text-sm">
            {{ __('Log out') }}
        </button>
    </form>
</x-guest-layout>
