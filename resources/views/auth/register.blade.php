<x-guest-layout title="Account access - SchoolSphere">
    <div>
        <span class="auth-chip">Account access</span>

        <h1 class="mt-4 text-[1.75rem] font-bold tracking-tight text-slate-950 sm:text-[1.9rem]">
            Accounts are provided by the school
        </h1>
        <p class="mt-2 text-sm leading-6 text-slate-500">
            SchoolSphere does not offer public sign-up. Your student, teacher, or parent account is provided by the school administrator.
        </p>
        <p class="mt-3 text-sm leading-6 text-slate-500">
            Contact your school administrator if you need portal access or have forgotten your sign-in details.
        </p>
    </div>

    <div class="mt-7 rounded-2xl border border-slate-200 bg-slate-50 p-4 text-sm leading-6 text-slate-600">
        Already have an account? Sign in with the credentials provided by your school.
    </div>

    <a href="{{ route('login') }}" class="auth-submit mt-6">
        <span>Go to sign in</span>
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
        </svg>
    </a>
</x-guest-layout>
