@extends('layouts.app')

@section('content')

  <div class="mx-auto max-w-7xl px-6 py-8">

    <h1 class="text-2xl font-bold text-gray-900">
      Internship Opportunity Management
    </h1>

    @if (session('success'))
      <div class="mt-4 rounded-lg bg-green-100 p-4 text-green-700">
        {{ session('success') }}
      </div>
    @endif

    <p class="mt-2 text-gray-600">
      Manage internship opportunities submitted by organizations.
    </p>

    <div class="mt-6">
      <a href="{{ route('admin.internship-opportunities.create') }}"
        class="inline-block rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">
        + Create Opportunity
      </a>
    </div>

    <div class="mt-8 overflow-x-auto rounded-lg border border-gray-200">

      <table class="w-full text-left text-sm">

        <thead class="bg-gray-100 text-gray-700">
          <tr>
            <th class="px-4 py-3">#</th>
            <th class="px-4 py-3">Title</th>
            <th class="px-4 py-3">Organization</th>
            <th class="px-4 py-3">Eligibility</th>
            <th class="px-4 py-3">Positions</th>
            <th class="px-4 py-3">Deadline</th>
            <th class="px-4 py-3">Approval</th>
            <th class="px-4 py-3">Publication</th>
            <th class="px-4 py-3">Actions</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-gray-200 bg-white">

          @forelse ($opportunities as $opportunity)

            <tr>
              <td class="px-4 py-3">
                {{ $opportunity->id }}
              </td>

              <td class="px-4 py-3">
                {{ $opportunity->title }}
              </td>

              <td class="px-4 py-3">
                {{ $opportunity->organization->name }}
              </td>

              <td class="px-4 py-3">
                {{ $opportunity->eligibility }}
              </td>

              <td class="px-4 py-3">
                {{ $opportunity->available_positions }}
              </td>

              <td class="px-4 py-3">
                {{ $opportunity->application_deadline }}
              </td>

              <td class="px-4 py-3">
                {{ $opportunity->approval_status }}
              </td>

              <td class="px-4 py-3">
                {{ $opportunity->publication_status }}
              </td>

              <td class="px-4 py-3">
                <div class="flex gap-2">

                  @if ($opportunity->approval_status === 'pending')

                    <form action="{{ route('admin.internship-opportunities.approve', $opportunity) }}" method="POST">
                      @csrf
                      @method('PATCH')

                      <button type="submit" class="rounded-lg bg-green-600 px-3 py-2 text-sm text-white hover:bg-green-700">
                        Approve
                      </button>
                    </form>

                    <form action="{{ route('admin.internship-opportunities.reject', $opportunity) }}" method="POST">
                      @csrf
                      @method('PATCH')

                      <button type="submit" class="rounded-lg bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">
                        Reject
                      </button>
                    </form>

                  @elseif ($opportunity->approval_status === 'approved' && $opportunity->publication_status === 'draft')

                    <form action="{{ route('admin.internship-opportunities.publish', $opportunity) }}" method="POST">
                      @csrf
                      @method('PATCH')

                      <button type="submit" class="rounded-lg bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
                        Publish
                      </button>
                    </form>

                  @elseif ($opportunity->publication_status === 'published')

                    <form action="{{ route('admin.internship-opportunities.close', $opportunity) }}" method="POST">
                      @csrf
                      @method('PATCH')

                      <button type="submit" class="rounded-lg bg-gray-600 px-3 py-2 text-sm text-white hover:bg-gray-700">
                        Close
                      </button>
                    </form>

                  @else

                    <span class="text-sm text-gray-500">
                      No actions available
                    </span>

                  @endif

                </div>
              </td>

            </tr>

          @empty

            <tr>
              <td colspan="9" class="px-4 py-8 text-center text-gray-500">
                No internship opportunities have been registered yet.
              </td>
            </tr>

          @endforelse

        </tbody>

      </table>

    </div>

    <div class="mt-6">
      {{ $opportunities->links() }}
    </div>

@endsection