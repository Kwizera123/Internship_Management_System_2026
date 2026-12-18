@extends('layouts.app')

@section('content')

    <div class="container mx-auto px-6 py-8">

        <h1 class="text-2xl font-bold mb-6">
            Apply for Internship
        </h1>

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


        <div class="bg-white shadow rounded-lg p-6">

            <h2 class="text-xl font-bold">
                {{ $opportunity->title }}
            </h2>

            <p class="text-gray-600 mt-2">
                Organization: {{ $opportunity->organization->name }}
            </p>

            <p class=" text-gray-600 mt-2">
                Location: {{ $opportunity->location }}
            </p>

            <p class="text-gray-600 mt-2">
                Application Deadline:
                {{ $opportunity->application_deadline->format('F j, Y') }}
            </p>

        </div>

        <div class="bg-white shadow rounded-lg p-6 mt-6">

            <h2 class="text-xl font-bold mb-4">
                Your Application
            </h2>



            <form method="POST" action="{{ route('student.internship-applications.store', $opportunity->id) }}">

                @csrf

                <div class="mb-4">

                    <label for="cover_letter" class="block font-medium mb-2">
                        Cover Letter
                    </label>

                    <textarea id="cover_letter" name="cover_letter" rows="6"
                        class=" w-full border border-gray-300 rounded-lg p-3"
                        placeholder="Explain why you are interested in this internship..."></textarea>

                </div>

                <div class="mt-6">

                    <button type="submit" class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Submit Application
                    </button>

                </div>

            </form>

        </div>




    </div>

@endsection