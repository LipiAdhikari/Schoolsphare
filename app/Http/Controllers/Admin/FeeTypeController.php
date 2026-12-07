<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeeTypeController extends Controller
{
    /**
     * Display the fee categories used to build invoices.
     */
    public function index(): View
    {
        $feeTypes = FeeType::withCount('invoiceItems')
            ->orderBy('name')
            ->get();

        return view('admin.fees.fee-types', compact('feeTypes'));
    }

    /**
     * Store a new fee category.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:fee_types,code'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        FeeType::create([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.fee-types.index')
            ->with('success', "Fee category '{$validated['name']}' created.");
    }

    /**
     * Remove an unused fee category.
     */
    public function destroy(FeeType $feeType): RedirectResponse
    {
        if ($feeType->invoiceItems()->exists()) {
            return redirect()->back()
                ->with('error', 'This fee category is already used on existing invoices and cannot be deleted.');
        }

        $feeType->delete();

        return redirect()->route('admin.fee-types.index')
            ->with('success', "Fee category '{$feeType->name}' deleted.");
    }
}
