<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventRequest;
use App\Models\Club;
use App\Models\Event;
use App\Models\User;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index(): View
    {
        // withCount, wiht(), loadCount. Laravel runs sql command.
        $events = Event::with('club')->withCount('attendees')->orderBy('starts_at')->paginate(9); // withCount() to fetch the registeredCount of all the events. not particular event.

        return view('events.index', ['events' => $events]);
    }

    // show , try to show sinle data. (blade file and controller method show, Route Model Binding)
    public function show(Event $event): View // select * from events where id = 21;
    {     
        // loadCount() is withCount() for one event we already have: it adds attendees_count
        // with(), withCount(), loadCount() -> to solve the N+1 problem. loadCount() is almost similar to withCount(). We use loadCount now becuase 
        // we want to fetch the count of all the registered user for the particular event.

        $event->loadCount('attendees');   // count of all the user registered for this event.    $event->attendees_count // attendees_count = number of registered user for the particular event.

        return view('events.show', [
            'event' => $event,
            'isRegistered' => $event->attendees()->where('user_id', Auth::id())->exists(), 
        ]);
    } 

    public function create(): View
    {
        Gate::authorize('create', Event::class);
        return view('events.create', [
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function store(EventRequest $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);
        $data = $request->validated(); // data validation

        $data['user_id'] = Auth::id(); // dummy user fetch and used it for the user_id field

        Event::create($data);  // Through Event Model it creates the data in database;

        return redirect()
            ->route('events.index')
            ->with('success', 'Event Created');  // redirect to index page
    }

    public function edit(Event $event): View
    {
        Gate::authorize('update', $event);
        return view('events.edit', [
            'event' => $event,
            'clubs' => Club::orderBy('name')->get(),
        ]);
    }

    public function update(EventRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);
        $event->update($request->validated()); 

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Event Updated'); 
    }

    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('destroy', $event);
        $event->delete();
        
        return redirect()
            ->route('events.index')
            ->with('success', 'Event Deleted');
    }
}


// $events should match the {event}

// Event (whole table), $event (particular row with the given id)
