@extends('layouts.app')

@section('title', 'Account Requests — SchoolSphere')

@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold tracking-tight text-slate-900">Account Requests</h1>

    @if ($errors->any())
        <p class="text-sm font-medium text-rose-600">{{ $errors->first() }}</p>
    @endif

    @forelse ($requests as $applicant)
        <x-card class="p-4 space-y-3">
            <div>
                <p class="font-semibold text-slate-900">{{ $applicant->name }}</p>
                <p class="text-sm text-slate-500">{{ $applicant->email }}</p>
            </div>
            <form method="POST" action="{{ route('admin.account-requests.approve', $applicant) }}" class="flex flex-wrap gap-3">
                @csrf @method('PATCH')
                <select name="role" required class="rounded-lg border-slate-300 text-sm">
                    <option value="">Choose role</option>
                    <option value="student">Student</option>
                    <option value="teacher">Teacher</option>
                    <option value="parent">Parent</option>
                </select>
                <select name="profile" class="rounded-lg border-slate-300 text-sm">
                    <option value="">No linked record</option>
                    @foreach ($profiles as $role => $records)
                        @foreach ($records as $record)
                            <option value="{{ $role }}:{{ $record->id }}">{{ ucfirst($role) }}: {{ $record->first_name }} {{ $record->last_name }}</option>
                        @endforeach
                    @endforeach
                </select>
                <button class="px-4 py-2 text-sm font-semibold text-white bg-indigo-600 rounded-lg">Approve</button>
            </form>
            <form method="POST" action="{{ route('admin.account-requests.reject', $applicant) }}">
                @csrf @method('DELETE')
                <button class="text-sm font-medium text-rose-600">Reject</button>
            </form>
        </x-card>
    @empty
        <p class="text-sm text-slate-500">No pending requests.</p>
    @endforelse

    {{ $requests->links() }}
</div>
@endsection
