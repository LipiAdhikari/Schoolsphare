@extends('layouts.app')

@section('title', 'Fee Categories — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Fee Categories</h1>
            <p class="mt-1 text-sm text-slate-500">Define reusable fee types (tuition, transport, laboratory, etc.) used to build invoices.</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('admin.invoices.index')">Back to Invoices</x-button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Create form -->
        <x-card title="Add Fee Category" description="Categories keep invoice lines consistent.">
            <form method="POST" action="{{ route('admin.fee-types.store') }}" class="space-y-4">
                @csrf
                <div>
                    <x-input-label for="name" value="Category Name" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required placeholder="e.g. Tuition Fee" />
                    <x-input-error :messages="$errors->get('name')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="code" value="Short Code" />
                    <x-text-input id="code" name="code" type="text" class="mt-1 block w-full" :value="old('code')" required placeholder="e.g. TUITION" />
                    <x-input-error :messages="$errors->get('code')" class="mt-1" />
                </div>
                <div>
                    <x-input-label for="description" value="Description (optional)" />
                    <textarea id="description" name="description" rows="2" class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">{{ old('description') }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-1" />
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500" checked>
                    Active and available for new invoices
                </label>
                <x-button type="submit" variant="primary" class="w-full">Create Category</x-button>
            </form>
        </x-card>

        <!-- List -->
        <x-card title="All Categories" description="Used categories are protected from deletion." class="lg:col-span-2" :padding="false">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50 text-xs uppercase tracking-wider text-slate-600">
                            <th class="py-3 px-4">Name</th>
                            <th class="py-3 px-4">Code</th>
                            <th class="py-3 px-4 text-center">Used On</th>
                            <th class="py-3 px-4 text-center">Status</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($feeTypes as $feeType)
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-slate-900">{{ $feeType->name }}</div>
                                    @if($feeType->description)
                                        <div class="text-[11px] text-slate-500">{{ $feeType->description }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 font-mono text-xs">{{ $feeType->code }}</td>
                                <td class="py-3 px-4 text-center text-xs">{{ $feeType->invoice_items_count }}</td>
                                <td class="py-3 px-4 text-center">
                                    <x-badge :variant="$feeType->is_active ? 'emerald' : 'slate'" size="sm">{{ $feeType->is_active ? 'Active' : 'Inactive' }}</x-badge>
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <form method="POST" action="{{ route('admin.fee-types.destroy', $feeType) }}" onsubmit="return confirm('Delete this fee category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded transition-colors">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-8">
                                    <x-empty-state title="No Fee Categories" description="Add your first fee category to start building invoices." />
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-card>
    </div>
</div>
@endsection
