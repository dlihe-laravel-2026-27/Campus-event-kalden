<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('club')->orderBy('starts_at')->paginate(9);

        return view('events.index', ['events' => $events]);
    }

    public function create(): View
    {
        return view('events.create', [
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $data['user_id'] = User::first()->id;

        Event::create($data);

        return redirect()->route('events.index');
    }
}

