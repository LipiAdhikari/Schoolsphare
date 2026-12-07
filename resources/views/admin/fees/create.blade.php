@extends('layouts.app')

@section('title', 'Create Invoice — SchoolSphere')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create Fee Invoice</h1>
            <p class="mt-1 text-sm text-slate-500">Invoice totals are always calculated on the server from the itemised lines below.</p>
        </div>
        <x-button variant="secondary" size="sm" :href="route('admin.invoices.index')">Back to Invoices</x-button>
    </div>

    <form method="POST" action="{{ route('admin.invoices.store') }}" class="space-y-6">
        @csrf

        <x-card title="Invoice Details">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <x-input-label for="student_id" value="Student" />
                    <select id="student_id" name="student_id" required class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="">Select a student…</option>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} ({{ $student->admission_number }})
                                @if($student->currentEnrollment?->classSection)
                                    — {{ $student->currentEnrollment->classSection->full_name }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('student_id')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="academic_year_id" value="Academic Year" />
                    <select id="academic_year_id" name="academic_year_id" required class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ (int) old('academic_year_id', $currentYear?->id) === $year->id ? 'selected' : '' }}>{{ $year->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('academic_year_id')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="issue_date" value="Issue Date" />
                    <x-text-input id="issue_date" name="issue_date" type="date" class="mt-1 block w-full" :value="old('issue_date', now()->toDateString())" required />
                    <x-input-error :messages="$errors->get('issue_date')" class="mt-1" />
                </div>

                <div>
                    <x-input-label for="due_date" value="Due Date" />
                    <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full" :value="old('due_date', now()->addDays(30)->toDateString())" required />
                    <x-input-error :messages="$errors->get('due_date')" class="mt-1" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="notes" value="Notes (optional)" />
                    <textarea id="notes" name="notes" rows="2" class="mt-1 block w-full text-sm border-slate-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500" placeholder="Internal remarks about this invoice…">{{ old('notes') }}</textarea>
                    <x-input-error :messages="$errors->get('notes')" class="mt-1" />
                </div>
            </div>
        </x-card>

        <x-card title="Invoice Items" description="Add one line per fee being charged.">
            <x-slot:actions>
                <x-button type="button" variant="outline" size="sm" id="add-line-button">+ Add Line</x-button>
            </x-slot:actions>

            <x-input-error :messages="$errors->get('items')" class="mb-3" />

            <div class="space-y-3" id="invoice-items">
                <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start p-3 rounded-lg border border-slate-200 bg-slate-50/50">
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Fee Type</label>
                        <select name="items[0][fee_type_id]" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="">Select…</option>
                            @foreach($feeTypes as $feeType)
                                <option value="{{ $feeType->id }}">{{ $feeType->name }} ({{ $feeType->code }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-4">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Description</label>
                        <input type="text" name="items[0][description]" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Optional detail">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Amount (NPR)</label>
                        <input type="number" step="0.01" min="0.01" name="items[0][amount]" required class="item-amount w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="0.00">
                    </div>
                    <div class="md:col-span-1 flex md:justify-end md:pt-6">
                        <button type="button" class="remove-row px-2 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded">Remove</button>
                    </div>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                <span class="text-sm text-slate-500">Server-calculated total (preview)</span>
                <span class="text-xl font-bold text-slate-900" id="invoice-total">NPR 0.00</span>
            </div>
        </x-card>

        <div class="flex items-center justify-end gap-2">
            <x-button variant="secondary" :href="route('admin.invoices.index')">Cancel</x-button>
            <x-button type="submit" variant="primary">Create Invoice</x-button>
        </div>
    </form>
</div>

<template id="item-row-template">
    <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start p-3 rounded-lg border border-slate-200 bg-slate-50/50">
        <div class="md:col-span-4">
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Fee Type</label>
            <select data-name="fee_type_id" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                <option value="">Select…</option>
                @foreach($feeTypes as $feeType)
                    <option value="{{ $feeType->id }}">{{ $feeType->name }} ({{ $feeType->code }})</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-4">
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Description</label>
            <input type="text" data-name="description" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Optional detail">
        </div>
        <div class="md:col-span-3">
            <label class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mb-1">Amount (NPR)</label>
            <input type="number" step="0.01" min="0.01" data-name="amount" required class="item-amount w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="0.00">
        </div>
        <div class="md:col-span-1 flex md:justify-end md:pt-6">
            <button type="button" class="remove-row px-2 py-1.5 text-xs font-medium text-rose-600 hover:bg-rose-50 rounded">Remove</button>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('invoice-items');
        const template = document.getElementById('item-row-template');
        const totalLabel = document.getElementById('invoice-total');
        let rowIndex = 1;

        function refreshNames() {
            container.querySelectorAll('.item-row').forEach(function (row, index) {
                row.querySelector('[data-name="fee_type_id"]').setAttribute('name', `items[${index}][fee_type_id]`);
                row.querySelector('[data-name="description"]').setAttribute('name', `items[${index}][description]`);
                row.querySelector('[data-name="amount"]').setAttribute('name', `items[${index}][amount]`);
            });
        }

        function refreshTotal() {
            let total = 0;
            container.querySelectorAll('.item-amount').forEach(function (input) {
                total += parseFloat(input.value) || 0;
            });
            totalLabel.textContent = 'NPR ' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }

        document.getElementById('add-line-button').addEventListener('click', function () {
            const fragment = template.content.cloneNode(true);
            const row = fragment.querySelector('.item-row');
            row.querySelectorAll('[data-name]').forEach(function (field) {
                field.setAttribute('name', `items[${rowIndex}][${field.dataset.name}]`);
            });
            container.appendChild(fragment);
            rowIndex++;
            refreshNames();
        });

        container.addEventListener('click', function (event) {
            if (!event.target.classList.contains('remove-row')) return;
            if (container.querySelectorAll('.item-row').length <= 1) return;
            event.target.closest('.item-row').remove();
            refreshNames();
            refreshTotal();
        });

        container.addEventListener('input', refreshTotal);
    });
</script>
@endsection
