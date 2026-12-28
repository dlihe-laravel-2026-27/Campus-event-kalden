<x-layout title="New club">
    <h1 class="mb-4">New club</h1>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <form action="{{ route('clubs.store') }}" method="POST">
                @csrf

                <x-input name="name" label="Name" required />
                {{-- The slug is made from the name, so its error is shown here, under the name. --}}
                @error('slug')
                    <div class="text-danger mb-3">{{ $message }}</div>
                @enderror

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea name="description" id="description" rows="3" class="form-control">{{ old('description') }}</textarea>
                </div>

                <button class="btn btn-primary">Save</button>
                <a href="{{ route('clubs.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</x-layout>