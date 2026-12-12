@extends('layouts.app')

@section('content')

  <div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">
      Available Internship Opportunities
    </h1>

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
              Application Deadline:
              {{ $opportunity->application_deadline->format('d M Y') }}
            </p>

            <p class="text-gray-600 mt-2">
              Eligibility: {{ ucfirst($opportunity->eligibility) }}
            </p>

            <div class="mt-6">
              <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Apply Now
              </button>
            </div>


          </div>

        @endforeach

      </div>

    @endif

  </div>

@endsection