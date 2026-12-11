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

    @if (session('error'))
      <div class="mt-4 rounded-lg bg-red-100 p-4 text-red-700">
        {{ session('error') }}
      </div>
    @endif

    <p class="mt-2 text-gray-600">
      Manage internship opportunities submitted by organizations.
    </p>

    <form action="{{ route('admin.internship-opportunities') }}" method="GET"
      class="mt-6 rounded-xl border border-gray-200 bg-white p-5">

      <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

        <div>
          <label for="search" class="mb-2 mt-5 block text-sm font-medium text-gray-700">
            Search by Opportunity Title
          </label>

          <input type="text" name="search" id="search" value="{{ request('search') }}"
            placeholder="Enter opportunity title..."
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500">
        </div>



        <div class="mt-5">
          <label for="organization_id" class="mb-2 block text-sm font-medium text-gray-700">
            Filter by Organization
          </label>

          <select name="organization_id" id="organization_id"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">

            <option value="">All Organizations</option>

            @foreach ($organizations as $organization)
              <option value="{{ $organization->id }}" @selected(request('organization_id') == $organization->id)>
                {{ $organization->name }}
              </option>
            @endforeach

          </select>
        </div>





        <div class="mt-5">
          <label for="eligibility" class="mb-2 block text-sm font-medium text-gray-700">
            Filter by Eligibility
          </label>

          <select name="eligibility" id="eligibility" class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">

            <option value="">All Eligibility Types</option>

            <option value="university" @selected(request('eligibility') === 'university')>
              University Students
            </option>

            <option value="secondary" @selected(request('eligibility') === 'secondary')>
              Secondary School Students
            </option>

            <option value="both" @selected(request('eligibility') === 'both')>
              Both
            </option>

          </select>
        </div>

        <div class="mt-5">
          <label for="approval_status" class="mb-2 block text-sm font-medium text-gray-700">
            Filter by Approval Status
          </label>

          <select name="approval_status" id="approval_status"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">

            <option value="">All Approval Statuses</option>

            <option value="pending" @selected(request('approval_status') === 'pending')>
              Pending
            </option>

            <option value="approved" @selected(request('approval_status') === 'approved')>
              Approved
            </option>

            <option value="rejected" @selected(request('approval_status') === 'rejected')>
              Rejected
            </option>

          </select>
        </div>


        <div class="mt-5">
          <label for="publication_status" class="mb-2 block text-sm font-medium text-gray-700">
            Filter by Publication Status
          </label>

          <select name="publication_status" id="publication_status"
            class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm">

            <option value="">All Publication Statuses</option>

            <option value="draft" @selected(request('publication_status') === 'draft')>
              Draft
            </option>

            <option value="published" @selected(request('publication_status') === 'published')>
              Published
            </option>

            <option value="closed" @selected(request('publication_status') === 'closed')>
              Closed
            </option>

          </select>
        </div>

        <div class="mt-6 flex flex-wrap gap-3">



          <button type="submit"
            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Search
          </button>



          <a href="{{ route('admin.internship-opportunities') }}"
            class="inline-flex items-center justify-center rounded-lg bg-gray-600 px-4 py-2 text-sm font-semibold text-white hover:bg-gray-900">
            Clear Filters
          </a>

        </div>

      </div>
    </form>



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
                @if ($opportunity->approval_status === 'pending')

                  <span class="rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-800">
                    Pending
                  </span>

                @elseif ($opportunity->approval_status === 'approved')

                  <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-800">
                    Approved
                  </span>

                @elseif ($opportunity->approval_status === 'rejected')

                  <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-semibold text-red-600">
                    Rejected
                  </span>

                @endif
              </td>

              <td class="px-4 py-3">

                @if ($opportunity->publication_status === 'draft')

                  <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-gray-700">
                    Draft
                  </span>

                @elseif ($opportunity->publication_status === 'published')

                  <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-800">
                    Published
                  </span>

                @elseif ($opportunity->publication_status === 'closed')

                  <span class="rounded-full bg-purple-100 px-3 py-1 text-xs font-semibold text-purple-800">
                    Closed
                  </span>

                @endif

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

                @if (
                    request()->filled('search') ||
                    request()->filled('organization_id') ||
                    request()->filled('eligibility') ||
                    request()->filled('approval_status') ||
                    request()->filled('publication_status')
                  )
                  No internship opportunities match your selected filters.
                @else
                  No internship opportunities have been registered yet.
                @endif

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