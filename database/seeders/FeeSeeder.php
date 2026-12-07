<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\FeeInvoice;
use App\Models\FeeType;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\Concerns\PreventsProductionSeeding;
use Illuminate\Database\Seeder;

class FeeSeeder extends Seeder
{
    use PreventsProductionSeeding;

    /**
     * Seed fee categories, demo invoices, and payments.
     */
    public function run(): void
    {
        $this->guardDemoData();

        $categories = [
            ['name' => 'Tuition Fee', 'code' => 'TUITION', 'description' => 'Monthly academic tuition charges.'],
            ['name' => 'Transport Fee', 'code' => 'TRANSPORT', 'description' => 'School bus and transport service.'],
            ['name' => 'Laboratory Fee', 'code' => 'LAB', 'description' => 'Science laboratory and practical materials.'],
            ['name' => 'Examination Fee', 'code' => 'EXAM', 'description' => 'Term examination processing fee.'],
        ];

        foreach ($categories as $category) {
            FeeType::updateOrCreate(['code' => $category['code']], $category + ['is_active' => true]);
        }

        $currentYear = AcademicYear::current()->first();
        $admin = User::where('role', 'admin')->first();

        if (! $currentYear) {
            return;
        }

        $tuition = FeeType::where('code', 'TUITION')->first();
        $transport = FeeType::where('code', 'TRANSPORT')->first();
        $lab = FeeType::where('code', 'LAB')->first();

        $alexander = Student::where('admission_number', 'STU-2026-0001')->first();
        $emily = Student::where('admission_number', 'STU-2026-0002')->first();

        // 1. Partially paid invoice for Alexander
        if ($alexander && $tuition && $transport) {
            $invoice = FeeInvoice::updateOrCreate(
                ['invoice_number' => 'INV-SEED-0001'],
                [
                    'student_id' => $alexander->id,
                    'academic_year_id' => $currentYear->id,
                    'issue_date' => '2026-04-05',
                    'due_date' => '2026-04-30',
                    'notes' => 'First term billing.',
                ]
            );

            $invoice->items()->updateOrCreate(
                ['fee_type_id' => $tuition->id],
                ['description' => 'Term 1 tuition', 'amount' => 45000.00]
            );
            $invoice->items()->updateOrCreate(
                ['fee_type_id' => $transport->id],
                ['description' => 'Term 1 transport', 'amount' => 8000.00]
            );

            $invoice->payments()->updateOrCreate(
                ['payment_number' => 'PAY-SEED-0001'],
                [
                    'amount' => 30000.00,
                    'payment_date' => '2026-04-15',
                    'payment_method' => 'bank_transfer',
                    'reference_number' => 'NIC-ASIA-884120',
                    'received_by_user_id' => $admin?->id,
                    'notes' => 'First instalment received.',
                ]
            );

            $invoice->recalculate();
        }

        // 2. Fully paid invoice for Emily
        if ($emily && $tuition && $lab) {
            $invoice = FeeInvoice::updateOrCreate(
                ['invoice_number' => 'INV-SEED-0002'],
                [
                    'student_id' => $emily->id,
                    'academic_year_id' => $currentYear->id,
                    'issue_date' => '2026-04-06',
                    'due_date' => '2026-04-28',
                    'notes' => 'First term billing.',
                ]
            );

            $invoice->items()->updateOrCreate(
                ['fee_type_id' => $tuition->id],
                ['description' => 'Term 1 tuition', 'amount' => 42000.00]
            );
            $invoice->items()->updateOrCreate(
                ['fee_type_id' => $lab->id],
                ['description' => 'Science laboratory access', 'amount' => 6000.00]
            );

            $invoice->payments()->updateOrCreate(
                ['payment_number' => 'PAY-SEED-0002'],
                [
                    'amount' => 48000.00,
                    'payment_date' => '2026-04-20',
                    'payment_method' => 'cash',
                    'reference_number' => null,
                    'received_by_user_id' => $admin?->id,
                    'notes' => 'Settled in full at the front office.',
                ]
            );

            $invoice->recalculate();
        }

        // 3. Overdue invoice for Alexander (second term)
        if ($alexander && $tuition) {
            $invoice = FeeInvoice::updateOrCreate(
                ['invoice_number' => 'INV-SEED-0003'],
                [
                    'student_id' => $alexander->id,
                    'academic_year_id' => $currentYear->id,
                    'issue_date' => '2026-06-01',
                    'due_date' => '2026-06-30',
                    'notes' => 'Second term billing — awaiting payment.',
                ]
            );

            $invoice->items()->updateOrCreate(
                ['fee_type_id' => $tuition->id],
                ['description' => 'Term 2 tuition', 'amount' => 45000.00]
            );

            $invoice->recalculate();
        }
    }
}
