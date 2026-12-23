@extends('layouts.app')

@section('content')

  <div class="container mx-auto px-6 py-8">

    <div class="mb-6">
      <a href="{{ route('student.my-applications') }}"
        class="bg-green-600 text-white px-5 py-2 rounded-lg hover:bg-green-700">
        My Applications
      </a>
    </div>

    @if (session('success'))
      <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-6">
        {{ session('success') }}
      </div>
    @endif

    @if (session('error'))
      <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
        {{ session('error') }}
      </div>
    @endif

    @if ($opportunities->isEmpty())

      <p class="text-gray-600">
        No internship opportunities are currently available.
      </p>

    @else

      <p class="text-gray-600">
        Available opportunities: {{ $opportunities->count() }}
      </p>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">

        @foreach ($opportunities as $opportunity)

          <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-xl font-bold">
              {{ $opportunity->title }}
            </h2>

            <p class="text-gray-600 mt-2">
              {{ $opportunity->description }}
            </p>

            <p class="text-gray-600 mt-2">
              Organization: {{ $opportunity->organization->name }}
            </p>

            <p class="text-gray-600 mt-2">
              Location: {{ $opportunity->location }}
            </p>

            <p class="text-gray-600 mt-2">
              Duration: {{ $opportunity->duration }}
            </p>

            <p class="text-gray-600 mt-2">
              Available Positions: {{ $opportunity->available_positions }}
            </p>

            <p class="text-gray-600 mt-2">
              Application Deadline: {{ $opportunity->application_deadline->format('F j, Y') }}
            </p>

            <p class="text-gray-600 mt-2">
              Eligibility: {{ ucfirst($opportunity->eligibility) }}
            </p>

            <div class="mt-6">
              <a href="{{ route('student.internship-applications.create', $opportunity->id) }}"
                class="bg-blue-600 text-white px-4 py-2 rounded">
                Apply Now
              </a>
            </div>


          </div>

        @endforeach

      </div>

    @endif

  </div>

@endsection