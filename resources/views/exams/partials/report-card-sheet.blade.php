<div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 sm:p-8 space-y-6 print:border-0 print:shadow-none print:p-0">
    <!-- School Transcript Header -->
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4 pb-6 border-b-2 border-slate-900">
        <div>
            <div class="text-xs font-bold uppercase tracking-widest text-indigo-600">SchoolSphere Academy</div>
            <h2 class="text-2xl font-bold text-slate-900 mt-1">Official Academic Report Card</h2>
            <p class="text-sm text-slate-600 mt-0.5">{{ $exam->name }} &bull; {{ $exam->term }} ({{ $exam->academicYear->name }})</p>
        </div>
        <div class="text-left sm:text-right">
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                {{ $reportCard['passed_all'] ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                {{ $reportCard['passed_all'] ? 'Passed' : 'Needs Improvement' }}
            </div>
            <div class="text-xs text-slate-400 mt-2 font-mono">Generated {{ now()->format('M d, Y') }}</div>
        </div>
    </div>

    <!-- Student Details Summary -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200 text-sm">
        <div>
            <div class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">Student Name</div>
            <div class="font-bold text-slate-900 mt-0.5">{{ $student->full_name }}</div>
        </div>
        <div>
            <div class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">Admission No.</div>
            <div class="font-mono font-semibold text-slate-900 mt-0.5">{{ $student->admission_number }}</div>
        </div>
        <div>
            <div class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">Class & Section</div>
            <div class="font-semibold text-slate-900 mt-0.5">
                {{ $reportCard['enrollment']?->classSection?->full_name ?? '—' }}
            </div>
        </div>
        <div>
            <div class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">Roll Number</div>
            <div class="font-mono font-semibold text-slate-900 mt-0.5">
                {{ $reportCard['enrollment']?->roll_number ?? '—' }}
            </div>
        </div>
    </div>

    <!-- Subject Marks Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm border border-slate-200 rounded-lg overflow-hidden">
            <thead>
                <tr class="bg-slate-900 text-white text-xs uppercase tracking-wider">
                    <th class="py-3 px-4">Subject</th>
                    <th class="py-3 px-4 text-center">Max Marks</th>
                    <th class="py-3 px-4 text-center">Pass Marks</th>
                    <th class="py-3 px-4 text-center">Marks Obtained</th>
                    <th class="py-3 px-4 text-center">Grade</th>
                    <th class="py-3 px-4 text-center">GPA</th>
                    <th class="py-3 px-4">Status / Remarks</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-200 text-slate-700">
                @forelse($reportCard['rows'] as $row)
                    <tr>
                        <td class="py-3 px-4">
                            <div class="font-semibold text-slate-900">{{ $row['exam_subject']->subject->name }}</div>
                            <div class="text-xs text-slate-400 font-mono">{{ $row['exam_subject']->subject->code }}</div>
                        </td>
                        <td class="py-3 px-4 text-center font-mono">{{ number_format($row['max_marks'], 1) }}</td>
                        <td class="py-3 px-4 text-center font-mono text-slate-500">{{ number_format($row['pass_marks'], 1) }}</td>
                        <td class="py-3 px-4 text-center font-mono font-bold text-slate-900">
                            @if($row['is_absent'])
                                <span class="text-rose-600">ABSENT</span>
                            @elseif($row['marks_obtained'] !== null)
                                {{ number_format($row['marks_obtained'], 1) }}
                            @else
                                <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-center font-bold">
                            {{ $row['grade'] }}
                        </td>
                        <td class="py-3 px-4 text-center font-mono">
                            {{ $row['grade_point'] !== null ? number_format((float) $row['grade_point'], 2) : '—' }}
                        </td>
                        <td class="py-3 px-4 text-xs">
                            @if($row['result'])
                                <span class="font-semibold {{ $row['passed'] ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $row['passed'] ? 'PASS' : 'FAIL' }}
                                </span>
                                @if($row['remarks'])
                                    <span class="text-slate-500 ml-1">&bull; {{ $row['remarks'] }}</span>
                                @endif
                            @else
                                <span class="text-slate-400 italic">Pending</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="p-6 text-center text-slate-400 italic">
                            No subject assessments recorded for this examination.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            @if(count($reportCard['rows']) > 0)
                <tfoot>
                    <tr class="bg-slate-50 font-bold text-slate-900 border-t-2 border-slate-300">
                        <td class="py-3 px-4">Grand Total & Summary</td>
                        <td class="py-3 px-4 text-center font-mono">{{ number_format($reportCard['total_max'], 1) }}</td>
                        <td class="py-3 px-4 text-center text-slate-400">—</td>
                        <td class="py-3 px-4 text-center font-mono text-indigo-700">{{ number_format($reportCard['total_obtained'], 1) }}</td>
                        <td class="py-3 px-4 text-center">{{ $reportCard['overall_grade'] }}</td>
                        <td class="py-3 px-4 text-center font-mono">{{ number_format($reportCard['gpa'], 2) }}</td>
                        <td class="py-3 px-4 text-xs">
                            {{ number_format($reportCard['percentage'], 2) }}% &bull; {{ $reportCard['overall_remarks'] }}
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>

    <!-- Signature Footer (Print-friendly) -->
    <div class="pt-8 mt-4 border-t border-slate-200 grid grid-cols-3 gap-8 text-center text-xs text-slate-500">
        <div>
            <div class="border-t border-slate-400 pt-2 mx-4">Class Teacher</div>
        </div>
        <div>
            <div class="border-t border-slate-400 pt-2 mx-4">Examination Controller</div>
        </div>
        <div>
            <div class="border-t border-slate-400 pt-2 mx-4">Principal</div>
        </div>
    </div>
</div>
