<x-layout>
    <x-slot:heading>
        Jobs Listing
    </x-slot:heading>

    <div class="container mt-4">
        <div class="row">
            @foreach ($jobs as $job)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ url('/jobs/' . $job->id) }}" class="text-decoration-none text-dark">
                                    {{ $job->title }}
                                </a>
                            </h5>
                            <h6 class="card-subtitle mb-2 text-muted">{{ $job->employer->name }}</h6>
                            <p class="card-text">
                                <strong>Salary:</strong> ${{ number_format($job->salary) }}
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-top-0">
                            <a href="{{ url('/jobs/' . $job->id) }}" class="btn btn-primary btn-sm w-100">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $jobs->links() }}
        </div>
    </div>
</x-layout>
