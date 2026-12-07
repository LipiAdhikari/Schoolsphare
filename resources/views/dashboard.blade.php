<x-app-layout>
    <x-slot:header>
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Dashboard</h1>
            <p class="text-xs text-slate-500 mt-0.5">Welcome back, {{ $user->name }}.</p>
        </div>
    </x-slot:header>

    <x-card title="Account Ready" description="Your account does not have a role-specific dashboard yet.">
        <p class="text-sm text-slate-600">
            Contact the school administrator to have your account role configured. Once a role is assigned,
            your portal will show the relevant academic, attendance, and fee information.
        </p>
        <x-slot:footer>
            <span class="text-xs text-slate-500">Current role: <span class="font-semibold text-slate-700">{{ $role }}</span></span>
        </x-slot:footer>
    </x-card>
</x-app-layout>
