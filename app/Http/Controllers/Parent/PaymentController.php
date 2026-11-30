<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $guardian = Guardian::with('students')
            ->where('user_id', $request->user()->id)
            ->first();

        abort_if(! $guardian, 403, 'Profil orang tua/wali tidak ditemukan.');

        $studentIds = $guardian->students->pluck('id');

        $payments = Payment::with(['student', 'course.subject', 'verifier'])
            ->whereIn('student_id', $studentIds)
            ->orderByRaw("CASE status WHEN 'unpaid' THEN 1 WHEN 'rejected' THEN 2 WHEN 'pending_verification' THEN 3 ELSE 4 END")
            ->latest('id')
            ->get();

        $summary = [
            'unpaid_total' => $payments->whereIn('status', ['unpaid', 'rejected'])->sum('amount'),
            'pending_count' => $payments->where('status', 'pending_verification')->count(),
            'paid_total' => $payments->where('status', 'paid')->sum('amount'),
        ];

        return view('parent.payments.index', compact('guardian', 'payments', 'summary'));
    }

    public function submit(Request $request, Payment $payment): RedirectResponse
    {
        $guardian = Guardian::with('students')
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        abort_unless($guardian->students->pluck('id')->contains($payment->student_id), 403);
        abort_if($payment->status === 'paid', 422, 'Tagihan ini sudah lunas.');

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'max:60'],
            'sender_name' => ['required', 'string', 'max:120'],
            'proof_reference' => ['required', 'string', 'max:120'],
            'proof_image' => ['nullable', 'image', 'max:2048'],
        ], [
            'payment_method.required' => 'Pilih metode pembayaran terlebih dahulu.',
            'sender_name.required' => 'Nama pengirim wajib diisi.',
            'proof_reference.required' => 'Nomor referensi atau keterangan bayar wajib diisi.',
        ]);

        $imagePath = $payment->proof_image;
        if ($request->hasFile('proof_image')) {
            $imagePath = $request->file('proof_image')->store('payment-proofs', 'public');
        }

        $payment->update([
            'guardian_id' => $guardian->id,
            'payment_method' => $validated['payment_method'],
            'sender_name' => $validated['sender_name'],
            'proof_reference' => $validated['proof_reference'],
            'proof_image' => $imagePath,
            'status' => 'pending_verification',
            'paid_at' => now(),
            'admin_note' => null,
        ]);

        return back()->with('success', 'Konfirmasi pembayaran terkirim. Menunggu verifikasi dari admin.');
    }
}