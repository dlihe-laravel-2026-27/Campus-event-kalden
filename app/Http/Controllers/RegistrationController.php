<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    // "My events": every event the current student registered for.
    public function index(): View
    {
        $events = Auth::user()
            ->registeredEvents()
            ->with('club') // the page shows each event's club: load them all in one query
            ->orderBy('starts_at')
            ->get();

        return view('registrations.index', ['events' => $events]);
    }

    public function store(Event $event): RedirectResponse
    {
        $student = Auth::user(); // sam
        
        // Is user already registered for this event
        if( $event->attendees()->where('user_id', $student->id)->exists()) {
            return back()->with('error', 'You are already registered for this event.');
        }

        // Is Event Capacity already full?
        if( $event->isFull()) { // true
            return back()->with('error', 'Sorry, this event is full.');
        }

        $event->attendees()->attach($student->id);

        return back()->with('success', 'You are registered. See you there!');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->attendees()->detach(Auth::id());
        return back()->with('success', 'Your Registration is cancelled.');
    }


}
