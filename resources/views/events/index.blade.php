<x-layout title="Events">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Upcoming events</h1>
        @can('create', App\Models\Event::class)
            <a href="{{ route('events.create') }}" class="btn btn-primary">New event</a>
        @endcan
    </div>

    <div class="row">
        {{-- @forelse is a foreach with an @empty part for when the list has nothing in it. --}}
        @forelse ($events as $event) 
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <span class="badge text-bg-warning mb-2">{{ $event->club->name }}</span>
                        <h5 class="card-title">
                            <a href="{{ route('events.show', $event) }}">{{ $event->title }}</a>
                        </h5>                        {{-- starts_at is a date object (see the cast in the Event model), so we can format it. --}}
                        <p class="card-text mb-1"><strong>When:</strong> {{ $event->starts_at->format('D j M Y, g:i A') }}</p>
                        <p class="card-text mb-1"><strong>Where:</strong> {{ $event->venue }}</p>
                        {{-- ?? shows "Unlimited" when capacity is null. --}}
                        {{-- <p class="card-text"><strong>Places:</strong> {{ $event->capacity ?? 'Unlimited' }}</p> --}}
                        <p class="card-text">
                            <strong> Registered: </strong>
                            @if($event->capacity)
                                {{ $event->attendees_count }} / {{ $event->capacity }}
                            @else
                                {{ $event->attendees_count }} (no limit)
                            @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">There are no upcoming events yet. Check back soon!</div>
            </div>
        @endforelse
    </div>

    {{-- Prints the page links (1, 2, 3, Next). Bootstrap-styled thanks to AppServiceProvider. --}}
    {{ $events->links() }}
</x-layout>