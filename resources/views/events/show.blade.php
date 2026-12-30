<x-layout :title="$event->title">
    <a href="{{ route('events.index') }}" class="btn btn-link px-0 mb-3">&larr; All events</a>

    <div class="card">
        <div class="card-body">
            <span class="badge text-bg-warning mb-2">{{ $event->club->name }}</span>
            <h1 class="card-title">{{ $event->title }}</h1>
            <p class="mb-1"><strong>When:</strong> {{ $event->starts_at->format('l j F Y, g:i A') }}</p>
            <p class="mb-1"><strong>Where:</strong> {{ $event->venue }}</p>
            {{-- places = 30 , registered user/ Total Capacity = 12/ 30 --}}
            <p>
                <strong> Registered : </strong>
                @if ($event->capacity)
                    {{ $event->attendees_count }} / {{ $event->capacity }}
                @else
                    {{ $event->attendees_count }} (no limit)
                @endif
            </p>
            <p class="card-text">{{ $event->description }}</p>

            {{-- Homework: who is coming. $event->attendees is the list of users from event_user. --}}
            <h2 class="h5 mt-4">Who is coming</h2>
            <ul>
                @forelse ($event->attendees as $attendee)
                    <li>{{ $attendee->name }}</li>
                @empty
                    <li class="text-muted">Nobody yet. Be the first!</li>
                @endforelse
            </ul>
            
            {{-- The right button for Sam. TEMPORARY until Day 7: we act as Sam. --}}
            @auth
                @if ($isRegistered)
                    <form action="{{ route('registrations.destroy', $event) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <span class="badge text-bg-success me-2">You are registered</span>
                        <button class="btn btn-outline-secondary btn-sm">Cancel registration</button>
                    </form>
                @elseif ($event->isFull())
                    <button type="button" class="btn btn-secondary" disabled>This event is full</button>
                @else
                    <form action="{{ route('registrations.store', $event) }}" method="POST">
                        @csrf
                        <button class="btn btn-success">Register</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary">Log in to register</a>
            @endauth
            
        </div> 
    </div>

    @can('update', $event)
        <div class="d-flex gap-2 mt-3">
            <a href="{{ route('events.edit', $event) }}" class="btn btn-primary">Edit</a>
            {{-- Delete changes data, so it must be a form (POST), never a link (GET). --}}
            <form action="{{ route('events.destroy', $event) }}" method="POST"
                onsubmit="return confirm('Delete this event?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    @endcan
</x-layout>
