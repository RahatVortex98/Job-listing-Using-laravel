<x-layout>
    <x-slot:heading>
        {{ $job->title }} Details
    </x-slot:heading>

    <h2>{{ $job->title }}</h2>
    <p><strong>Salary:</strong> {{ $job->salary }}</p>
    <p><strong>Description:</strong> {{ $job->description }}</p>

    <a href="/jobs" class="btn btn-secondary mt-3">← Back to all jobs</a>
    <a href="/jobs/{{ $job->id }}/edit" class="btn btn-primary mt-3">Edit Job</a>
</x-layout>
