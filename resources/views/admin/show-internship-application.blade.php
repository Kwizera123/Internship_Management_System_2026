@extends('layouts.app')

@section('content')

  <div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">
      Internship Application Details
    </h1>

    <div class="bg-white shadow rounded-lg p-6 mb-6">

      <h2 class="text-xl font-bold mb-4">
        Student Information
      </h2>

      <p class="mb-2">
        <strong>Student Number:</strong>
        {{ $application->student->student_number }}
      </p>

      <p class="mb-2">
        <strong>Full Name:</strong>
        {{ $application->student->first_name }}
        {{ $application->student->last_name }}
      </p>

      <p class="mb-2">
        <strong>Student Type:</strong>
        {{ ucfirst($application->student->student_type) }}
      </p>

    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">

      <h2 class="text-xl font-bold mb-4">
        Internship Information
      </h2>

      <p class="mb-2">
        <strong>Position:</strong>
        {{ $application->internshipOpportunity->title }}
      </p>

      <p class="mb-2">
        <strong>Organization:</strong>
        {{ $application->internshipOpportunity->organization->name }}
      </p>

      <p class="mb-2">
        <strong>Location:</strong>
        {{ $application->internshipOpportunity->location }}
      </p>

      <p class="mb-2">
        <strong>Application Deadline:</strong>
        {{ $application->internshipOpportunity->application_deadline->format('F j, Y') }}
      </p>

    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">

      <h2 class="text-xl font-bold mb-4">
        Student Cover Letter
      </h2>

      <div class="text-gray-700 whitespace-pre-line">
        {{ $application->cover_letter }}
      </div>

    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">

      <h2 class="text-xl font-bold mb-4">
        Application Information
      </h2>

      <p class="mb-2">
        <strong>Application Status:</strong>
        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
      </p>

      <p class="mb-2">
        <strong>Submitted At:</strong>
        {{ $application->submitted_at?->format('F j, Y h:i A') ?? 'N/A' }}
      </p>

    </div>

    <div class="mt-6">

      <a href="{{ route('admin.internship-applications') }}"
        class="bg-gray-600 text-white px-5 py-2 rounded-lg hover:bg-gray-700">
        Back to Applications
      </a>

    </div>




  </div>

@endsection