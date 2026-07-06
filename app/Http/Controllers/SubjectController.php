<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(): View
    {
        $subjects = Auth::user()
            ->subjects()
            ->withCount('assignments')
            ->orderBy('name')
            ->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create(): View
    {
        return view('subjects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        Auth::user()->subjects()->create($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', __('messages.subjects.created'));
    }

    public function edit(Subject $subject): View
    {
        $this->authorizeSubject($subject);

        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $this->authorizeSubject($subject);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $subject->update($validated);

        return redirect()
            ->route('subjects.index')
            ->with('success', __('messages.subjects.updated'));
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $this->authorizeSubject($subject);

        $subject->delete();

        return redirect()
            ->route('subjects.index')
            ->with('success', __('messages.subjects.deleted'));
    }

    private function authorizeSubject(Subject $subject): void
    {
        abort_unless($subject->user_id === Auth::id(), 403);
    }
}
