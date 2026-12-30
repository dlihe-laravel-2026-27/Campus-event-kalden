<x-layout title="Clubs">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Clubs</h1>
        @can('create', \App\Models\Club::class)
            <a href="{{ route('clubs.create') }}" class="btn btn-primary">New club</a>
        @endcan
    </div>

    <div class="row">
        @forelse ($clubs as $club)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('clubs.show', $club) }}">{{ $club->name }}</a>
                        </h5>
                        <p class="card-text">{{ $club->description }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col">
                <div class="alert alert-info">There are no clubs yet.</div>
            </div>
        @endforelse
    </div>
</x-layout>