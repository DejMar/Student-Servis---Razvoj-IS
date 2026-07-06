<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $subjectsCount = $user->subjects()->count();

        $pendingCount = Assignment::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
            ->where('status', Assignment::STATUS_PENDING)
            ->count();

        $upcomingAssignments = Assignment::query()
            ->with('subject')
            ->whereHas('subject', fn ($query) => $query->where('user_id', $user->id))
            ->where('status', Assignment::STATUS_PENDING)
            ->whereDate('due_date', '>=', now()->toDateString())
            ->orderBy('due_date')
            ->limit(5)
            ->get();

        return view('dashboard', compact('subjectsCount', 'pendingCount', 'upcomingAssignments'));
    }
}
