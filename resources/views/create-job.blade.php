<x-layout>
    <x-slot:heading>
        Create Job
    </x-slot:heading>

    <form method="POST" action="/jobs">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input 
                type="text" 
                name="title" 
                class="form-control" 
                id="title" 
                placeholder="Enter job title"
                >
                @error('title')
                <p>{{ $message }}</p>
                @enderror
        </div>

        <div class="mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input 
                type="number" 
                name="salary" 
                class="form-control" 
                id="salary" 
                placeholder="Enter salary"
                >
                @error('salary')
                <p>{{ $message }}</p>
                @enderror
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>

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


    </form>
</x-layout>
