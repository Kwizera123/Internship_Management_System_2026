@extends('layouts.app')

@section('content')

  <div class="p-6">



    <h1 class="text-2xl font-bold text-gray-800">
      Accepted Internship Applications
    </h1>

    <p class="mt-2 text-sm text-gray-600">
      Applications approved for internship placement.
    </p>

    <p class="mt-2 text-sm text-gray-600">
      Eligible Applications: {{ $applications->count() }}
    </p>

    <div class="mt-6 overflow-x-auto">

      <table class="w-full border-collapse border border-gray-300">

        <thead class="bg-gray-100">
          <tr>
            <th class="border border-gray-300 p-3">Student</th>
            <th class="border border-gray-300 p-3">Student Number</th>
            <th class="border border-gray-300 p-3">Internship Opportunity</th>
            <th class="border border-gray-300 p-3">Organization</th>
            <th class="border border-gray-300 p-3">Submitted Date</th>
            <th class="border border-gray-300 p-3">Actions</th>
          </tr>
        </thead>

        <tbody>

          @forelse ($applications as $application)

            <tr>
              <td class="border border-gray-300 p-3">
                {{ $application->student->first_name }}
                {{ $application->student->last_name }}
              </td>

              <td class="border border-gray-300 p-3">
                {{ $application->student->student_number }}
              </td>

              <td class="border border-gray-300 p-3">
                {{ $application->internshipOpportunity->title }}
              </td>

              <td class="border border-gray-300 p-3">
                {{ $application->internshipOpportunity->organization->name }}
              </td>

              <td class="border border-gray-300 p-3">
                {{ optional($application->submitted_at)->format('d M Y') }}
              </td>

              <td class="border border-gray-300 p-3">
                <span class="text-sm text-gray-500">
                  Ready for placement
                </span>
              </td>
            </tr>

          @empty

            <tr>
              <td colspan="6" class="border border-gray-300 p-3 text-center">
                No accepted applications are currently available for placement.
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>

  </div>

@endsection