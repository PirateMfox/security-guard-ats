<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-4">Welcome, {{ Auth::user()->name }}!</h3>

                    @php
                        $application = \App\Models\Applicant::where('user_id', auth()->id())->first();
                    @endphp

                    @if($application)
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                            <p class="text-blue-700">Your application has been received! You can review your submitted details and track your status below.</p>
                        </div>

                        <div class="mt-4 border rounded-md bg-gray-50 shadow-sm overflow-hidden">
                            
                            <div class="bg-gray-200 px-6 py-4 flex justify-between items-center border-b">
                                <h4 class="text-lg font-bold text-gray-800">Application Summary</h4>
                                <div class="text-right">
                                    <span class="text-sm text-gray-500 mr-2">Current Status:</span>
                                    <span class="px-4 py-1 bg-yellow-200 text-yellow-800 rounded-full text-sm font-bold tracking-wide uppercase">
                                        {{ $application->status }}
                                    </span>
                                </div>
                            </div>

                            @if($application->remarks)
                                <div class="px-6 pt-6">
                                    <div class="p-4 bg-indigo-50 border-l-4 border-indigo-500 rounded-r-md">
                                        <p class="text-sm font-bold text-indigo-800 uppercase tracking-wider mb-1">Message from HR:</p>
                                        <p class="text-indigo-900 italic">"{{ $application->remarks }}"</p>
                                    </div>
                                </div>
                            @endif

                            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h5 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-1">Personal Information</h5>
                                    <p class="mb-2"><span class="font-semibold text-gray-700">Full Name:</span> {{ $application->first_name }} {{ $application->middle_name }} {{ $application->last_name }} {{ $application->suffix }}</p>
                                    <p class="mb-2"><span class="font-semibold text-gray-700">Gender:</span> {{ $application->gender }}</p>
                                    <p class="mb-2"><span class="font-semibold text-gray-700">Date Applied:</span> {{ $application->created_at->format('F d, Y h:i A') }}</p>
                                </div>

                                <div>
                                    <h5 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-1">Contact Details</h5>
                                    <p class="mb-2"><span class="font-semibold text-gray-700">Email:</span> {{ $application->email }}</p>
                                    <p class="mb-2"><span class="font-semibold text-gray-700">Contact Number:</span> {{ $application->contact_number }}</p>
                                </div>

                                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-6 mt-2">
                                    <div>
                                        <h5 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-1">Additional Details</h5>
                                        <p class="mb-2"><span class="font-semibold text-gray-700">Height:</span> {{ $application->height }}</p>
                                        <p class="mb-2"><span class="font-semibold text-gray-700">Weight:</span> {{ $application->weight }}</p>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-3 border-b pb-1">Security Credentials</h5>
                                        <p class="mb-2"><span class="font-semibold text-gray-700">License Number (LESP):</span> {{ $application->license_number ?: 'None / Not yet licensed' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    @else
                        <div class="bg-blue-50 border-l-4 border-blue-400 p-4 mb-6">
                            <p class="text-blue-700">This is your Applicant Dashboard. You can view the status of your application here.</p>
                        </div>

                        <div class="mt-4">
                            <p class="mb-4 text-gray-600">You haven't submitted an application yet. Click the button below to start.</p>
                            <a href="{{ url('/apply') }}" class="inline-flex items-center px-6 py-3 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                Apply Now
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>