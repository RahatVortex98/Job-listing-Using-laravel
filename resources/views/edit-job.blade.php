<x-layout>
    <x-slot:heading>
        Edit Job: {{ $job->title }}
    </x-slot:heading>

    <form method="POST" action="/jobs/{{ $job->id }}">
        @method('PATCH')
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input 
                type="text" 
                name="title" 
                id="title"
                class="form-control"
                value="{{ old('title', $job->title) }}"
                required
            >
            @error('title')
                <p class="text-danger mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input 
                type="number" 
                name="salary" 
                id="salary"
                class="form-control"
                value="{{ old('salary', $job->salary) }}"
                required
            >
            @error('salary')
                <p class="text-danger mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/jobs/{{ $job->id }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" form="delete-form" class="btn btn-danger">Delete</button>
        </div>
    </form>

    <form id="delete-form" method="POST" action="/jobs/{{ $job->id }}" class="d-none">
        @csrf
        @method('DELETE')
    </form>
</x-layout>



        {{-- for Both error --}}
{{-- @if ($errors->any())
    <div class="alert alert-danger mt-3">
        <h5 class="alert-heading">⚠️ Please fix the following errors:</h5>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif --}}