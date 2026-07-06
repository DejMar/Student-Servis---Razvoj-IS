<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ObligationController extends Controller
{
    public function index(Request $request): View
    {
        $date = $request->input('date', now()->toDateString());

        $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $assignments = Assignment::query()
            ->with('subject')
            ->whereHas('subject', fn ($query) => $query->where('user_id', Auth::id()))
            ->whereDate('due_date', $date)
            ->orderBy('due_date')
            ->get();

        $datesWithObligations = Assignment::query()
            ->whereHas('subject', fn ($query) => $query->where('user_id', Auth::id()))
            ->selectRaw('due_date, COUNT(*) as total')
            ->groupBy('due_date')
            ->orderBy('due_date')
            ->pluck('total', 'due_date');

        return view('obligations.index', compact('assignments', 'date', 'datesWithObligations'));
    }
}
