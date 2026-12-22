@extends('layouts.app')

@section('content')

  <div class="container mx-auto px-6 py-8">

    <h1 class="text-2xl font-bold mb-6">
      Internship Applications
    </h1>

    <p class="text-gray-600">
      Total Applications: {{ $applications->count() }}
    </p>

    @if ($applications->isEmpty())

      <p class="text-gray-600 mt-6">
        No internship applications have been submitted yet.
      </p>

    @else

      <div class="overflow-x-auto mt-6">

        <table class="w-full bg-white shadow rounded-lg">

          <thead class="bg-gray-100">

            <tr>
              <th class="p-3 text-left">Student</th>
              <th class="p-3 text-left">Internship</th>
              <th class="p-3 text-left">Organization</th>
              <th class="p-3 text-left">Status</th>
              <th class="p-3 text-left">Submitted At</th>
              <th class="p-3 text-left">Action</th>
            </tr>

          </thead>

          <tbody>

            @foreach ($applications as $application)

              <tr class="border-t">

                <td class="p-3">
                  {{ $application->student->first_name }}
                  {{ $application->student->last_name }}
                </td>

                <td class="p-3">
                  {{ $application->internshipOpportunity->title }}
                </td>

                <td class="p-3">
                  {{ $application->internshipOpportunity->organization->name }}
                </td>


                <td class="p-3">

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

                </td>

                <td class="p-3">
                  {{ $application->submitted_at?->format('F j, Y') ?? 'N/A' }}
                </td>

                <td class="p-3">

                  <a href="{{ route('admin.internship-applications.show', $application->id) }}"
                    class="text-blue-600 hover:underline">
                    View
                  </a>

                </td>

              </tr>

            @endforeach

          </tbody>

        </table>

      </div>

    @endif

</div>@endsection