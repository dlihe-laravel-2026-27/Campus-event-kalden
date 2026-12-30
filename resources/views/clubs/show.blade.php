<x-layout :title="$club->name">
    <a href="{{ route('clubs.index') }}" class="btn btn-link px-0 mb-3">&larr; All clubs</a>

    <h1>{{ $club->name }}</h1>
    <p class="text-muted">{{ $club->slug }}</p>
    <p>{{ $club->description }}</p>

    @can('update', $club)
        <div class="d-flex gap-2 mb-4">
            <a href="{{ route('clubs.edit', $club) }}" class="btn btn-primary">Edit</a>

            <form action="{{ route('clubs.destroy', $club) }}" method="POST"
                onsubmit="return confirm('Delete this club and all its events?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    @endcan

    <h2 class="h4">Events</h2>
    <ul>
        @forelse ($events as $event)
            <li><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></li>
        @empty
            <li>No events yet.</li>
        @endforelse
    </ul>
</x-layout>