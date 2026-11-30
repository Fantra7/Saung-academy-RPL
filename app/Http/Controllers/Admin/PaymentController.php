<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');

        $query = Payment::with(['student.guardians', 'course.subject', 'verifier'])
            ->latest('id');

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $payments = $query->get();

        $allPayments = Payment::all();
        $stats = [
            'paid_total' => $allPayments->where('status', 'paid')->sum('amount'),
            'pending_count' => $allPayments->where('status', 'pending_verification')->count(),
            'unpaid_total' => $allPayments->whereIn('status', ['unpaid', 'rejected'])->sum('amount'),
        ];

        $enrollments = Enrollment::with(['student', 'course'])
            ->where('status', 'active')
            ->get();

        return view('admin.payments.index', compact('payments', 'stats', 'statusFilter', 'enrollments'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'enrollment_id' => ['required', 'exists:enrollments,id'],
            'billing_period' => ['required', 'string', 'max:80'],
            'sessions_count' => ['required', 'integer', 'min:1', 'max:30'],
            'amount' => ['required', 'integer', 'min:1000'],
        ]);

        $enrollment = Enrollment::with(['student.guardians', 'course'])->findOrFail($validated['enrollment_id']);

        Payment::create([
            'invoice_code' => 'INV-' . now()->format('Ym') . '-' . strtoupper(Str::random(4)),
            'enrollment_id' => $enrollment->id,
            'student_id' => $enrollment->student_id,
            'guardian_id' => $enrollment->student->guardians->first()?->id,
            'course_id' => $enrollment->course_id,
            'billing_period' => $validated['billing_period'],
            'sessions_count' => $validated['sessions_count'],
            'amount' => $validated['amount'],
            'status' => 'unpaid',
        ]);

        return back()->with('success', 'Tagihan baru berhasil diterbitkan untuk ' . $enrollment->student->full_name . '.');
    }

    public function generateMonthly(Request $request): RedirectResponse
    {
        $period = $request->input('billing_period', now()->translatedFormat('F Y'));
        $enrollments = Enrollment::with(['student.guardians', 'course'])
            ->where('status', 'active')
            ->get();

        $created = 0;
        foreach ($enrollments as $enr) {
            $exists = Payment::where('enrollment_id', $enr->id)
                ->where('billing_period', $period)
                ->exists();

            if ($exists) {
                continue;
            }

            $sessions = 4;
            Payment::create([
                'invoice_code' => 'INV-' . now()->format('Ym') . '-' . strtoupper(Str::random(4)),
                'enrollment_id' => $enr->id,
                'student_id' => $enr->student_id,
                'guardian_id' => $enr->student->guardians->first()?->id,
                'course_id' => $enr->course_id,
                'billing_period' => $period,
                'sessions_count' => $sessions,
                'amount' => (int) $enr->course->price * $sessions,
                'status' => 'unpaid',
            ]);
            $created++;
        }

        return back()->with('success', "{$created} tagihan periode {$period} berhasil diterbitkan.");
    }

    public function verify(Request $request, Payment $payment): RedirectResponse
    {
        $action = $request->input('action', 'approve');

        if ($action === 'reject') {
            $payment->update([
                'status' => 'rejected',
                'admin_note' => $request->input('admin_note', 'Bukti transfer belum sesuai, silakan unggah ulang.'),
            ]);

            return back()->with('info', 'Pembayaran ditolak dan dikembalikan ke orang tua untuk diperbaiki.');
        }

        $payment->update([
            'status' => 'paid',
            'payment_method' => $payment->payment_method ?: 'Tunai di Saung',
            'paid_at' => $payment->paid_at ?: now(),
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'admin_note' => $request->input('admin_note'),
        ]);

        return back()->with('success', 'Tagihan ' . $payment->invoice_code . ' telah diverifikasi LUNAS.');
    }
}