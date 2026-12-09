<x-guest-layout title="Request access - SchoolSphere">
    <span class="auth-chip">Request access</span>
    <h1 class="mt-4 text-[1.75rem] font-bold tracking-tight text-slate-950">Create your account</h1>
    <p class="mt-2 text-sm leading-6 text-slate-500">A school administrator reviews each request before you can sign in.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
        @csrf
        @foreach (['name' => ['Full name', 'text'], 'email' => ['Email address', 'email'], 'password' => ['Password', 'password'], 'password_confirmation' => ['Confirm password', 'password']] as $field => [$label, $type])
            <div>
                <label for="{{ $field }}" class="auth-label">{{ $label }}</label>
                <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" class="auth-input" required
                       @if ($type !== 'password') value="{{ old($field) }}" @endif>
                @error($field)<p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>@enderror
            </div>
        @endforeach
        <button type="submit" class="auth-submit">Send request</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">Already approved? <a href="{{ route('login') }}" class="auth-link">Sign in</a></p>
</x-guest-layout>
