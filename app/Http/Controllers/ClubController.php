<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClubRequest;
use App\Models\Club;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ClubController extends Controller
{
    public function index(): View
    {
        return view('clubs.index', ['clubs' => Club::orderBy('name')->get()]);
    }

    public function show(Club $club): View
    {
        return view('clubs.show', [
            'club' => $club,
            'events' => $club->events()->orderBy('starts_at')->get(),
        ]);
    }

    public function create(): View
    {
        return view('clubs.create');
    }

    public function store(ClubRequest $request): RedirectResponse
    {
        Club::create($request->validated());

        return redirect()
            ->route('clubs.index')
            ->with('success', 'Club created.');
    }

    public function edit(Club $club): View
    {
        return view('clubs.edit', ['club' => $club]);
    }

    public function update(ClubRequest $request, Club $club): RedirectResponse
    {
        $club->update($request->validated());

        return redirect()
            ->route('clubs.show', $club)
            ->with('success', 'Club updated.');
    }

    public function destroy(Club $club): RedirectResponse
    {
        // The events table says cascadeOnDelete, so the club's events are deleted too.
        $club->delete();

        return redirect()
            ->route('clubs.index')
            ->with('success', 'Club deleted.');
    }
}