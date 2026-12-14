<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        abort_if(!$user, 401);

        $inquiries = Inquiry::with('inventory')
            ->where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $totalInquiries = Inquiry::where('user_id', $user->id)->count();

        $pendingInquiries = Inquiry::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $completedInquiries = Inquiry::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        return view('frontend.account.dashboard', compact(
            'user',
            'inquiries',
            'totalInquiries',
            'pendingInquiries',
            'completedInquiries'
        ));
    }

    public function showInquiry($id)
    {
        $user = Auth::user();

        abort_if(!$user, 401);

        $inquiry = Inquiry::with('inventory')
            ->where('user_id', $user->id)
            ->findOrFail($id);

        return view('frontend.account.inquiry-details', compact('inquiry'));
    }
}
