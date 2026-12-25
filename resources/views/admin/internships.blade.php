@extends('layouts.app')

@section('content')

    <div class="p-6">

        <h1 class="text-2xl font-bold text-gray-800">
            Internship Placements
        </h1>

        <p class="mt-2 text-sm text-gray-600">
            Total Placements: {{ $internships->count() }}
        </p>

        <div class="mt-6 overflow-x-auto">

            <table class="w-full border-collapse border border-gray-300">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 p-3">Student</th>
                        <th class="border border-gray-300 p-3">Student Number</th>
                        <th class="border border-gray-300 p-3">Organization</th>
                        <th class="border border-gray-300 p-3">Start Date</th>
                        <th class="border border-gray-300 p-3">End Date</th>
                        <th class="border border-gray-300 p-3">Status</th>
                        <th class="border border-gray-300 p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($internships as $internship)

                        <tr>
                            <td class="border border-gray-300 p-3">
                                {{ $internship->student->first_name }}
                                {{ $internship->student->last_name }}
                            </td>

                            <td class="border border-gray-300 p-3">
                                {{ $internship->student->student_number }}
                            </td>

                            <td class="border border-gray-300 p-3">
                                {{ $internship->organization_name }}
                            </td>

                            <td class="border border-gray-300 p-3">
                                {{ \Carbon\Carbon::parse($internship->start_date)->format('d M Y') }}
                            </td>

                            <td class="border border-gray-300 p-3">
                                {{ \Carbon\Carbon::parse($internship->end_date)->format('d M Y') }}
                            </td>

                            <td class="border border-gray-300 p-3">

                                @php
                                    $statusClasses = match ($internship->status) {
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'approved' => 'bg-blue-100 text-blue-800',
                                        'ongoing' => 'bg-green-100 text-green-800',
                                        'completed' => 'bg-gray-100 text-gray-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp

                                <span class="rounded-full px-3 py-1 text-sm font-medium {{ $statusClasses }}">
                                    {{ ucfirst($internship->status) }}
                                </span>

                            </td>

                            <td class="border border-gray-300 p-3">
                                <span class="text-sm text-gray-500">
                                    No actions available
                                </span>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="border border-gray-300 p-3 text-center">
                                No internship placements found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>


            </table>

        </div>

    </div>

@endsection