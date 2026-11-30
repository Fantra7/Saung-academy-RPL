<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSession;
use App\Models\Mentor;
use App\Models\MentorPayroll;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(): View
    {
        $payrolls = MentorPayroll::with(['mentor', 'disburser'])
            ->orderByRaw("CASE status WHEN 'ready' THEN 1 ELSE 2 END")
            ->latest('id')
            ->get();

        $mentors = Mentor::orderBy('full_name')->get()->map(function ($mentor) {
            $completedSessions = ClassSession::whereHas('course', fn ($q) => $q->where('mentor_id', $mentor->id))
                ->where('status', 'completed')
                ->count();
            $mentor->completed_sessions_count = $completedSessions;
            return $mentor;
        });

        $stats = [
            'ready_total' => $payrolls->where('status', 'ready')->sum('net_amount'),
            'disbursed_total' => $payrolls->where('status', 'disbursed')->sum('net_amount'),
            'slip_count' => $payrolls->count(),
        ];

        return view('admin.payrolls.index', compact('payrolls', 'mentors', 'stats'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'mentor_id' => ['required', 'exists:mentors,id'],
            'period_label' => ['required', 'string', 'max:80'],
            'total_sessions' => ['required', 'integer', 'min:1', 'max:100'],
            'rate_per_session' => ['required', 'integer', 'min:10000'],
            'bonus_amount' => ['nullable', 'integer', 'min:0'],
            'deduction_amount' => ['nullable', 'integer', 'min:0'],
            'bank_name' => ['nullable', 'string', 'max:60'],
            'account_number' => ['nullable', 'string', 'max:60'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $mentor = Mentor::findOrFail($validated['mentor_id']);
        $base = $validated['total_sessions'] * $validated['rate_per_session'];
        $bonus = (int) ($validated['bonus_amount'] ?? 0);
        $deduction = (int) ($validated['deduction_amount'] ?? 0);
        $net = max(0, $base + $bonus - $deduction);

        MentorPayroll::create([
            'slip_code' => 'SLP-' . now()->format('Ym') . '-' . strtoupper(Str::random(4)),
            'mentor_id' => $mentor->id,
            'period_label' => $validated['period_label'],
            'total_sessions' => $validated['total_sessions'],
            'rate_per_session' => $validated['rate_per_session'],
            'base_amount' => $base,
            'bonus_amount' => $bonus,
            'deduction_amount' => $deduction,
            'net_amount' => $net,
            'bank_name' => $validated['bank_name'] ?: 'Transfer Bank',
            'account_number' => $validated['account_number'],
            'account_holder' => $mentor->full_name,
            'status' => 'ready',
            'notes' => $validated['notes'],
        ]);

        return back()->with('success', 'Slip gaji mentor ' . $mentor->full_name . ' berhasil dibuat dan siap dicairkan.');
    }

    public function disburse(Request $request, MentorPayroll $payroll): RedirectResponse
    {
        abort_if($payroll->status === 'disbursed', 422, 'Slip gaji ini sudah dicairkan.');

        $validated = $request->validate([
            'bank_name' => ['required', 'string', 'max:60'],
            'account_number' => ['nullable', 'string', 'max:60'],
            'disbursement_reference' => ['required', 'string', 'max:100'],
        ]);

        $payroll->update([
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'] ?: $payroll->account_number,
            'disbursement_reference' => $validated['disbursement_reference'],
            'status' => 'disbursed',
            'disbursed_at' => now(),
            'disbursed_by' => $request->user()->id,
        ]);

        return back()->with('success', 'Pencairan honor ' . $payroll->slip_code . ' sebesar Rp ' . number_format($payroll->net_amount, 0, ',', '.') . ' berhasil dicatat.');
    }
}