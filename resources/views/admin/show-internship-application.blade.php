@extends('layouts.app')

@section('content')

  <div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">
      Internship Application Details
    </h1>

    @if (session('success'))
      <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
        {{ session('success') }}
      </div>
    @endif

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

        @if ($application->status === 'pending')

          <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
            Pending
          </span>

        @elseif ($application->status === 'under_review')

          <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
            Under Review
          </span>

        @elseif ($application->status === 'accepted')

          <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
            Accepted
          </span>

        @elseif ($application->status === 'rejected')

          <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
            Rejected
          </span>

        @elseif ($application->status === 'withdrawn')

          <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
            Withdrawn
          </span>

        @endif

      </p>

      <p class="mb-2">
        <strong>Submitted At:</strong>
        {{ $application->submitted_at?->format('F j, Y h:i A') ?? 'N/A' }}
      </p>

    </div>


    <div class="bg-white shadow rounded-lg p-6 mb-6">

      <h2 class="text-xl font-bold mb-4">
        Review Application
      </h2>

      <form method="POST" action="{{ route('admin.internship-applications.update-status', $application->id) }}">

        @csrf
        @method('PATCH')

        <div class="mb-4">

          <label for="status" class="block font-medium mb-2">
            Update Application Status
          </label>

          <select name="status" id="status" class="w-full border border-gray-300 rounded-lg p-3">

            <option value="under_review">Under Review</option>
            <option value="accepted">Accepted</option>
            <option value="rejected">Rejected</option>

          </select>

        </div>

        <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
          Update Status
        </button>

      </form>

    </div>



    <div class="mt-6">

      <a href="{{ route('admin.internship-applications') }}"
        class="bg-gray-600 text-white px-5 py-2 rounded-lg hover:bg-gray-700">
        Back to Applications
      </a>

    </div>




  </div>

@endsection