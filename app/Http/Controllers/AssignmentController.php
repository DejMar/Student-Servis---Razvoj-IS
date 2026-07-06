<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AssignmentController extends Controller
{
    public function index(): View
    {
        $assignments = Assignment::query()
            ->with('subject')
            ->whereHas('subject', fn ($query) => $query->where('user_id', Auth::id()))
            ->orderBy('due_date')
            ->get();

        return view('assignments.index', compact('assignments'));
    }

    public function create(): View
    {
        $subjects = Auth::user()->subjects()->orderBy('name')->get();

        return view('assignments.create', compact('subjects'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,completed'],
        ]);

        $this->authorizeSubjectId((int) $validated['subject_id']);

        Assignment::create($validated);

        return redirect()
            ->route('assignments.index')
            ->with('success', __('messages.assignments.created'));
    }

    public function edit(Assignment $assignment): View
    {
        $this->authorizeAssignment($assignment);

        $subjects = Auth::user()->subjects()->orderBy('name')->get();

        return view('assignments.edit', compact('assignment', 'subjects'));
    }

    public function update(Request $request, Assignment $assignment): RedirectResponse
    {
        $this->authorizeAssignment($assignment);

        $validated = $request->validate([
            'subject_id' => ['required', 'exists:subjects,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'in:pending,completed'],
        ]);

        $this->authorizeSubjectId((int) $validated['subject_id']);

        $assignment->update($validated);

        return redirect()
            ->route('assignments.index')
            ->with('success', __('messages.assignments.updated'));
    }

    public function destroy(Assignment $assignment): RedirectResponse
    {
        $this->authorizeAssignment($assignment);

        $assignment->delete();

        return redirect()
            ->route('assignments.index')
            ->with('success', __('messages.assignments.deleted'));
    }

    private function authorizeAssignment(Assignment $assignment): void
    {
        abort_unless($assignment->subject->user_id === Auth::id(), 403);
    }

    private function authorizeSubjectId(int $subjectId): void
    {
        abort_unless(
            Subject::where('id', $subjectId)->where('user_id', Auth::id())->exists(),
            403
        );
    }
}
