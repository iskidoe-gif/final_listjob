<x-layout>
    <h1>{{ $job->title }}</h1>
    <p>Salary: {{ $job->salary }}</p>
    <p>Job Description: {{ $job->job_description }}</p>

    <p><a href="/jobs">Back to job list</a></p>
</x-layout>
