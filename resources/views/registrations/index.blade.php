<x-layout title="My events">
    <h1 class="mb-4">My events</h1>

    <div class="list-group">
        @forelse ($events as $event)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <a href="{{ route('events.show', $event) }}" class="fw-bold">{{ $event->title }}</a>
                    <div class="text-muted small">
                        {{ $event->club->name }} · {{ $event->starts_at->format('D j M Y, g:i A') }} · {{ $event->venue }}
                    </div>
                </div>

                <form action="{{ route('registrations.destroy', $event) }}" method="POST"
                      onsubmit="return confirm('Cancel your registration for this event?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-secondary btn-sm">Cancel</button>
                </form>
            </div>
        @empty
            <div class="list-group-item text-muted">
                You haven't registered for any events yet. <a href="{{ route('events.index') }}">Browse events</a>
            </div>
        @endforelse
    </div>
</x-layout>