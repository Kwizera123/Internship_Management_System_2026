@extends('layouts.app')

@section('content')

  <div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">
      My Internship Applications
    </h1>

    @if ($applications->count() > 0)

      @foreach ($applications as $application)

        <div class="bg-white shadow rounded-lg p-6 mb-6">

          <h2 class="text-xl font-bold">
            {{ $application->internshipOpportunity->title }}
          </h2>

          <p class="text-gray-600 mt-2">
            Organization:
            {{ $application->internshipOpportunity->organization->name }}
          </p>

          <p class="text-gray-600 mt-2">
            Submitted:
            {{ $application->submitted_at->format('F j, Y') }}
          </p>

          <div class="mt-4">

            <p class="font-medium mb-2">
              Application Status:
            </p>

            @if ($application->status === 'pending')
              <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                Pending
              </span>

            @elseif ($application->status === 'under_review')
              <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-semibold">
                Under Review
              </span>

            @elseif ($application->status === 'accepted')
              <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">
                Accepted
              </span>

            @elseif ($application->status === 'rejected')
              <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">
                Rejected
              </span>

            @elseif ($application->status === 'withdrawn')
              <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm font-semibold">
                Withdrawn
              </span>
            @endif

          </div>

          <p class="mt-4 font-medium">
            Application Status:



        </div>

      @endforeach

    @else

      <p class="text-gray-600">
        You have not submitted any internship applications yet.
      </p>

    @endif



  </div>

@endsection