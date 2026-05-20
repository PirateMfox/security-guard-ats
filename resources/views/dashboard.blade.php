<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Applicant Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <span class="block sm:inline font-semibold">{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative shadow-sm" role="alert">
                    <strong class="font-bold">Oops!</strong>
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2 text-gray-800">Welcome, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-500 text-sm mb-6">Manage your security guard application and pre-employment requirements here.</p>

                    @php
                        $application = \App\Models\Applicant::where('user_id', auth()->id())->first();
                    @endphp

                    @if($application)
                        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-8 flex flex-col md:flex-row justify-between items-center rounded-r-md shadow-sm">
                            <div class="mb-3 md:mb-0">
                                <h4 class="text-blue-800 font-bold text-lg">Application Active</h4>
                                <p class="text-blue-600 text-sm mt-1">Your application has been recorded securely in the SGRS database.</p>
                            </div>
                            <a href="{{ route('applicants.printConfirmation', $application->id) }}" target="_blank" class="text-sm bg-white hover:bg-gray-100 text-blue-700 font-bold py-2 px-4 border border-blue-200 rounded shadow-sm flex items-center gap-2 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                Print Confirmation
                            </a>
                        </div>

                        <div class="mb-8 p-6 bg-white border border-gray-200 rounded-lg shadow-sm">
                            <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-6">Recruitment Progress</h4>
                            
                            <div class="relative">
                                <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-gray-200">
                                    @php
                                        $progress = 25; // Submitted
                                        if(in_array($application->status, ['Under Review', 'Screened'])) $progress = 50;
                                        if(in_array($application->status, ['For Interview', 'For Written Exam'])) $progress = 75;
                                        if($application->status == 'Hired') $progress = 100;
                                        if($application->status == 'Rejected') $progress = 100;
                                    @endphp
                                    <div style="width: {{ $progress }}%" class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center {{ $application->status == 'Rejected' ? 'bg-red-500' : 'bg-green-500' }} transition-all duration-500"></div>
                                </div>
                                <div class="flex justify-between text-xs font-semibold text-gray-500">
                                    <div class="text-center w-1/4 {{ $progress >= 25 ? 'text-gray-900' : '' }}">1. Submitted</div>
                                    <div class="text-center w-1/4 {{ $progress >= 50 ? 'text-gray-900' : '' }}">2. Screened</div>
                                    <div class="text-center w-1/4 {{ $progress >= 75 ? 'text-gray-900' : '' }}">3. Assessment</div>
                                    <div class="text-center w-1/4 {{ $progress == 100 ? ($application->status == 'Rejected' ? 'text-red-600' : 'text-green-600') : '' }}">
                                        4. {{ $application->status == 'Rejected' ? 'Rejected' : 'Hired' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                            
                            <div class="lg:col-span-1 space-y-6">
                                
                                <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                    <div class="bg-gray-200 px-4 py-3 border-b border-gray-300">
                                        <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider">Current Status</h4>
                                    </div>
                                    <div class="p-4 text-center">
                                        <span class="inline-block px-4 py-1.5 rounded-full text-sm font-bold tracking-wide uppercase
                                            @if($application->status == 'Pending' || $application->status == 'Submitted') bg-yellow-100 text-yellow-800 border border-yellow-200
                                            @elseif(in_array($application->status, ['Under Review', 'Screened', 'For Interview', 'For Written Exam'])) bg-blue-100 text-blue-800 border border-blue-200
                                            @elseif($application->status == 'Hired') bg-green-100 text-green-800 border border-green-200
                                            @else bg-red-100 text-red-800 border border-red-200 @endif shadow-sm">
                                            {{ $application->status }}
                                        </span>
                                    </div>
                                </div>

                                @if($application->remarks)
                                    <div class="bg-indigo-50 border border-indigo-100 rounded-lg shadow-sm overflow-hidden">
                                        <div class="bg-indigo-100 px-4 py-3 border-b border-indigo-200 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                            <h4 class="text-sm font-bold text-indigo-800 uppercase tracking-wider">Message from HR</h4>
                                        </div>
                                        <div class="p-4">
                                            <p class="text-indigo-900 text-sm italic">"{{ $application->remarks }}"</p>
                                        </div>
                                    </div>
                                @elseif(in_array($application->status, ['Pending', 'Submitted']))
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg shadow-sm p-4 text-sm text-gray-600">
                                        <p>Your records are currently in the queue for automated and manual screening. Please wait 2-3 business days for updates.</p>
                                    </div>
                                @endif

                                @if($application->interview_date)
                                    <div class="bg-purple-50 border border-purple-200 rounded-lg shadow-sm overflow-hidden">
                                        <div class="bg-purple-100 px-4 py-3 border-b border-purple-200 flex items-center gap-2">
                                            <svg class="w-4 h-4 text-purple-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <h4 class="text-sm font-bold text-purple-800 uppercase tracking-wider">Interview Schedule</h4>
                                        </div>
                                        <div class="p-4 space-y-3 text-sm text-purple-900">
                                            <div class="flex justify-between items-center border-b border-purple-100 pb-2">
                                                <span class="font-semibold text-purple-600">Date:</span>
                                                <span class="font-bold">{{ \Carbon\Carbon::parse($application->interview_date)->format('F d, Y') }}</span>
                                            </div>
                                            <div class="flex justify-between items-center border-b border-purple-100 pb-2">
                                                <span class="font-semibold text-purple-600">Time:</span>
                                                <span class="font-bold">{{ $application->interview_time ? \Carbon\Carbon::parse($application->interview_time)->format('h:i A') : 'TBA' }}</span>
                                            </div>
                                            <div>
                                                <span class="font-semibold text-purple-600 block mb-1">Venue / Details:</span>
                                                <span class="font-bold block bg-white p-2 rounded border border-purple-100">{{ $application->interview_venue ?? 'TBA' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="lg:col-span-2 space-y-6">
                                
                                <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
                                    <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                                        <h4 class="text-base font-bold text-gray-800">Application Summary</h4>
                                    </div>
                                    
                                    <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 border-b pb-1">Personal Information</h5>
                                            <p class="mb-1 text-sm"><span class="font-semibold text-gray-600">Name:</span> {{ $application->first_name }} {{ $application->last_name }} {{ $application->suffix }}</p>
                                            <p class="mb-1 text-sm"><span class="font-semibold text-gray-600">Gender:</span> {{ $application->gender }}</p>
                                            <p class="mb-1 text-sm"><span class="font-semibold text-gray-600">Applied:</span> {{ $application->created_at->format('M d, Y') }}</p>
                                        </div>

                                        <div>
                                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 border-b pb-1">Contact Details</h5>
                                            <p class="mb-1 text-sm"><span class="font-semibold text-gray-600">Email:</span> {{ $application->email }}</p>
                                            <p class="mb-1 text-sm"><span class="font-semibold text-gray-600">Phone:</span> {{ $application->contact_number }}</p>
                                        </div>

                                        <div>
                                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 border-b pb-1">Physical Profile</h5>
                                            <p class="mb-1 text-sm"><span class="font-semibold text-gray-600">Height:</span> {{ $application->height }} cm</p>
                                            <p class="mb-1 text-sm"><span class="font-semibold text-gray-600">Weight:</span> {{ $application->weight }} kg</p>
                                        </div>
                                        
                                        <div>
                                            <h5 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-2 border-b pb-1">Security Credentials</h5>
                                            <p class="mb-1 text-sm">
                                                <span class="font-semibold text-gray-600">LESP License:</span> 
                                                @if($application->license_number)
                                                    <span class="bg-gray-100 px-2 py-0.5 rounded font-mono text-gray-700 border border-gray-200">{{ $application->license_number }}</span>
                                                @else
                                                    <span class="text-gray-400 italic">None Provided</span>
                                                @endif
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @if($application->status === 'Hired')
                                    <div class="bg-white border border-green-200 rounded-lg shadow-sm overflow-hidden">
                                        <div class="bg-green-50 px-6 py-4 border-b border-green-200">
                                            <h4 class="text-base font-bold text-green-800 flex items-center gap-2">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                Phase 2: Pre-Employment Requirements (201 Files)
                                            </h4>
                                        </div>
                                        
                                        <div class="p-6">
                                            <p class="text-sm text-gray-600 mb-6">Congratulations! You are officially hired. Please upload clear PDF or JPG copies of your required documents below to finalize your onboarding.</p>

                                            <form action="{{ route('applicant.uploadDocuments') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                                                @csrf
                                                
                                                <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                                                    <label class="block text-sm font-bold text-gray-700 mb-2">1. NBI Clearance <span class="text-xs font-normal text-gray-400">(Max 2MB)</span></label>
                                                    @if($application->nbi_clearance)
                                                        <div class="flex items-center justify-between bg-white p-3 border border-green-200 rounded text-sm">
                                                            <span class="text-green-600 font-semibold flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Uploaded Successfully</span>
                                                            <a href="{{ asset('storage/' . $application->nbi_clearance) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">View File</a>
                                                        </div>
                                                    @else
                                                        <input type="file" name="nbi_clearance" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300">
                                                    @endif
                                                    @error('nbi_clearance') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                                                </div>

                                                <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                                                    <label class="block text-sm font-bold text-gray-700 mb-2">2. Medical Certificate <span class="text-xs font-normal text-gray-400">(Max 2MB)</span></label>
                                                    @if($application->medical_certificate)
                                                        <div class="flex items-center justify-between bg-white p-3 border border-green-200 rounded text-sm">
                                                            <span class="text-green-600 font-semibold flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Uploaded Successfully</span>
                                                            <a href="{{ asset('storage/' . $application->medical_certificate) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">View File</a>
                                                        </div>
                                                    @else
                                                        <input type="file" name="medical_certificate" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300">
                                                    @endif
                                                    @error('medical_certificate') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                                                </div>

                                                <div class="bg-gray-50 p-4 rounded-md border border-gray-200">
                                                    <label class="block text-sm font-bold text-gray-700 mb-2">3. Neuro-Psychiatric Exam <span class="text-xs font-normal text-gray-400">(Max 2MB)</span></label>
                                                    @if($application->neuro_exam)
                                                        <div class="flex items-center justify-between bg-white p-3 border border-green-200 rounded text-sm">
                                                            <span class="text-green-600 font-semibold flex items-center gap-1"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg> Uploaded Successfully</span>
                                                            <a href="{{ asset('storage/' . $application->neuro_exam) }}" target="_blank" class="text-blue-600 hover:underline font-semibold">View File</a>
                                                        </div>
                                                    @else
                                                        <input type="file" name="neuro_exam" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-gray-200 file:text-gray-700 hover:file:bg-gray-300">
                                                    @endif
                                                    @error('neuro_exam') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
                                                </div>

                                                @if(!$application->nbi_clearance || !$application->medical_certificate || !$application->neuro_exam)
                                                    <div class="pt-4 flex justify-end">
                                                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2.5 px-6 rounded shadow-md transition ease-in-out duration-150 flex items-center gap-2">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                                            Submit Documents
                                                        </button>
                                                    </div>
                                                @endif
                                            </form>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                    @else
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center max-w-2xl mx-auto mt-8 shadow-sm">
                            <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            <h3 class="text-xl font-bold text-gray-800 mb-2">No Application Found</h3>
                            <p class="text-gray-600 mb-6">You haven't submitted your security guard application yet. Start your journey by filling out the application form.</p>
                            <a href="{{ url('/apply') }}" class="inline-flex items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 shadow-md transition ease-in-out duration-150">
                                Start Application Now
                            </a>
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>