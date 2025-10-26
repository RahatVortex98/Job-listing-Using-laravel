<x-layout>
    <x-slot:heading>
        Register
    </x-slot:heading>

    <form method="POST" action="/register">
        @csrf
        <div class="mb-3">
            <label for="Name" class="form-label">Name</label>
            <input 
                type="name" 
                name="name" 
                class="form-control" 
                id="name" 
                {{-- placeholder="Enter Your Name" --}}
                >
                @error('name')
                <p>{{ $message }}</p>
                @enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input 
                type="email" 
                name="email" 
                class="form-control" 
                id="email" 
                {{-- placeholder="Enter Your Email" --}}
                >
                @error('email')
                <p>{{ $message }}</p>
                @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input 
                type="password" 
                name="password" 
                class="form-control" 
                id="password" 
                {{-- placeholder="Enter salary" --}}
                >
               
        </div>
        <div class="mb-3">
            <label for="password_confrimation" class="form-label">Confirm Password</label>
            <input 
               type="password" 
                name="password_confirmation" 
                class="form-control" 
                id="password_confirmation">
                
               
        </div>

        <button type="submit" class="btn btn-primary">Register</button>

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
