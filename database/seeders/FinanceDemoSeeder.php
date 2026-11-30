<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Mentor;
use App\Models\MentorPayroll;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Database\Seeder;

class FinanceDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $enrollments = Enrollment::with(['student.guardians', 'course'])->where('status', 'active')->get();

        foreach ($enrollments as $idx => $enr) {
            $guardian = $enr->student->guardians->first();
            $amount = (int) $enr->course->price * 4;

            if ($idx === 0) {
                Payment::firstOrCreate(
                    ['invoice_code' => 'INV-202611-0001'],
                    [
                        'enrollment_id' => $enr->id,
                        'student_id' => $enr->student_id,
                        'guardian_id' => $guardian?->id,
                        'course_id' => $enr->course_id,
                        'billing_period' => 'November 2026',
                        'sessions_count' => 4,
                        'amount' => $amount,
                        'payment_method' => 'Transfer Bank BCA',
                        'sender_name' => $guardian?->full_name ?? 'Wali Siswa',
                        'proof_reference' => 'TRX-BCA-9928174',
                        'status' => 'paid',
                        'paid_at' => now()->subDays(3),
                        'verified_by' => $admin?->id,
                        'verified_at' => now()->subDays(2),
                    ]
                );
            } elseif ($idx === 1) {
                Payment::firstOrCreate(
                    ['invoice_code' => 'INV-202611-0002'],
                    [
                        'enrollment_id' => $enr->id,
                        'student_id' => $enr->student_id,
                        'guardian_id' => $guardian?->id,
                        'course_id' => $enr->course_id,
                        'billing_period' => 'November 2026',
                        'sessions_count' => 4,
                        'amount' => $amount,
                        'payment_method' => 'QRIS Saung Academy',
                        'sender_name' => $guardian?->full_name ?? 'Wali Siswa',
                        'proof_reference' => 'QRIS-202611-4410',
                        'status' => 'pending_verification',
                        'paid_at' => now()->subHours(5),
                    ]
                );
            } else {
                Payment::firstOrCreate(
                    ['invoice_code' => 'INV-202611-000' . ($idx + 1)],
                    [
                        'enrollment_id' => $enr->id,
                        'student_id' => $enr->student_id,
                        'guardian_id' => $guardian?->id,
                        'course_id' => $enr->course_id,
                        'billing_period' => 'November 2026',
                        'sessions_count' => 4,
                        'amount' => $amount,
                        'status' => 'unpaid',
                    ]
                );
            }
        }

        $mentors = Mentor::all();
        foreach ($mentors as $mIdx => $mentor) {
            if ($mIdx === 0) {
                MentorPayroll::firstOrCreate(
                    ['slip_code' => 'SLP-202610-0001'],
                    [
                        'mentor_id' => $mentor->id,
                        'period_label' => 'Oktober 2026',
                        'total_sessions' => 12,
                        'rate_per_session' => 75000,
                        'base_amount' => 900000,
                        'bonus_amount' => 100000,
                        'deduction_amount' => 0,
                        'net_amount' => 1000000,
                        'bank_name' => 'Transfer Bank BCA',
                        'account_number' => '7310-4829-11',
                        'account_holder' => $mentor->full_name,
                        'status' => 'disbursed',
                        'disbursed_at' => now()->subDays(10),
                        'disbursement_reference' => 'PAYOUT-BCA-77412',
                        'disbursed_by' => $admin?->id,
                    ]
                );
            }

            MentorPayroll::firstOrCreate(
                ['slip_code' => 'SLP-202611-000' . ($mIdx + 1)],
                [
                    'mentor_id' => $mentor->id,
                    'period_label' => 'November 2026',
                    'total_sessions' => 8,
                    'rate_per_session' => 75000,
                    'base_amount' => 600000,
                    'bonus_amount' => 50000,
                    'deduction_amount' => 0,
                    'net_amount' => 650000,
                    'bank_name' => 'Transfer Bank BCA',
                    'account_number' => '7310-4829-11',
                    'account_holder' => $mentor->full_name,
                    'status' => 'ready',
                ]
            );
        }
    }
}