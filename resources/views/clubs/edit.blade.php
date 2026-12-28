<x-layout title="Edit club">
    <h1 class="mb-4">Edit club</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <form action="{{ route('clubs.update', $club) }}" method="POST">
                @csrf
                @method('PUT')

                <x-input name="name" label="Name" :value="$club->name" required />
                @error('slug')
                    <div class="text-danger mb-3">{{ $message }}</div>
                @enderror

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control">{{ old('description', $club->description) }}</textarea>
                </div>

                <button class="btn btn-primary">Save changes</button>
                <a href="{{ route('clubs.show', $club) }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-layout>