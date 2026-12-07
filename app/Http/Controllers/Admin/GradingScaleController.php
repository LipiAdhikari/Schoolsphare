<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GradingScale;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GradingScaleController extends Controller
{
    /**
     * Display configurable grading scales.
     */
    public function index(): View
    {
        $scales = GradingScale::orderByDesc('min_percentage')->get();

        return view('admin.exams.grading-scales', compact('scales'));
    }

    /**
     * Store a new grading rule.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'grade' => ['required', 'string', 'max:10', 'unique:grading_scales,grade'],
            'min_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'max_percentage' => ['required', 'numeric', 'gte:min_percentage', 'max:100'],
            'grade_point' => ['required', 'numeric', 'min:0', 'max:4'],
            'remarks' => ['nullable', 'string', 'max:100'],
        ]);

        // Prevent overlapping percentage bands
        $overlaps = GradingScale::where('min_percentage', '<=', $validated['max_percentage'])
            ->where('max_percentage', '>=', $validated['min_percentage'])
            ->exists();

        if ($overlaps) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['min_percentage' => 'This percentage range overlaps with an existing grading rule.']);
        }

        GradingScale::create($validated);

        return redirect()->route('admin.grading-scales.index')
            ->with('success', "Grading rule '{$validated['grade']}' added successfully.");
    }

    /**
     * Remove a grading rule.
     */
    public function destroy(GradingScale $gradingScale): RedirectResponse
    {
        $grade = $gradingScale->grade;
        $gradingScale->delete();

        return redirect()->route('admin.grading-scales.index')
            ->with('success', "Grading rule '{$grade}' removed.");
    }
}
