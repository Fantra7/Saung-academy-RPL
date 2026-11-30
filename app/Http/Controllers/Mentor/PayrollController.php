<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\MentorPayroll;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(Request $request): View
    {
        $mentor = Mentor::where('user_id', $request->user()->id)->first();
        abort_if(! $mentor, 403, 'Profil mentor tidak ditemukan.');

        $payrolls = MentorPayroll::with('disburser')
            ->where('mentor_id', $mentor->id)
            ->latest('id')
            ->get();

        $summary = [
            'disbursed_total' => $payrolls->where('status', 'disbursed')->sum('net_amount'),
            'ready_total' => $payrolls->where('status', 'ready')->sum('net_amount'),
            'total_sessions' => $payrolls->sum('total_sessions'),
        ];

        return view('mentor.payrolls.index', compact('mentor', 'payrolls', 'summary'));
    }
}