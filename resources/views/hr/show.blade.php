<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Applicant Profile') }}: <span class="text-indigo-600">{{ $applicant->first_name }} {{ $applicant->last_name }}</span>
            </h2>
            <a href="{{ route('hr.dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold py-2 px-4 rounded-md transition">
                &larr; Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-8">
                
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b pb-6 mb-6">
                    <div class="flex items-center gap-6">
                        <div class="h-24 w-24 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-700 text-3xl font-bold shadow-sm">
                            {{ substr($applicant->first_name, 0, 1) }}{{ substr($applicant->last_name, 0, 1) }}
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">
                                {{ $applicant->first_name }} {{ $applicant->middle_name }} {{ $applicant->last_name }} {{ $applicant->suffix }}
                            </h1>
                            <p class="text-gray-500 mt-1">LESP No: <span class="font-semibold text-gray-700">{{ $applicant->license_number ?? 'N/A' }}</span></p>
                            <span class="inline-block mt-2 px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-bold uppercase tracking-wide">
                                Status: {{ $applicant->status }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="col-span-1 space-y-6">
                        
                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Contact Information</h3>
                            <ul class="space-y-3 text-sm">
                                <li>
                                    <span class="block text-gray-500 text-xs uppercase">Email Address</span>
                                    <span class="font-medium text-gray-900">{{ $applicant->email }}</span>
                                </li>
                                <li>
                                    <span class="block text-gray-500 text-xs uppercase">Phone Number</span>
                                    <span class="font-medium text-gray-900">{{ $applicant->contact_number }}</span>
                                </li>
                            </ul>
                        </div>

                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Physical Details</h3>
                            <div class="grid grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="block text-gray-500 text-xs uppercase">Gender</span>
                                    <span class="font-medium text-gray-900">{{ $applicant->gender ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs uppercase">Height</span>
                                    <span class="font-medium text-gray-900">{{ $applicant->height ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="block text-gray-500 text-xs uppercase">Weight</span>
                                    <span class="font-medium text-gray-900">{{ $applicant->weight ?? 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-5 rounded-lg border border-gray-100">
                            <h3 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Documents</h3>
                            <div class="space-y-2">
                                @if($applicant->resume_path)
                                    <a href="{{ asset('storage/' . $applicant->resume_path) }}" target="_blank" class="block w-full text-center bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold py-2 px-4 rounded border border-indigo-200 transition">View Resume</a>
                                @endif
                                
                                @if($applicant->birth_certificate_path)
                                    <a href="{{ asset('storage/' . $applicant->birth_certificate_path) }}" target="_blank" class="block w-full text-center bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold py-2 px-4 rounded border border-gray-300 transition">View Birth Certificate</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-span-2 space-y-6">
                        
                        <div class="bg-blue-50 p-5 rounded-lg border border-blue-100 shadow-sm">
                            <h3 class="text-lg font-bold text-blue-900 mb-3">Screening Action</h3>
                            <form action="{{ route('hr.updateStatus', $applicant->id) }}" method="POST" class="flex flex-col sm:flex-row gap-4 items-end">
                                @csrf @method('PATCH')
                                <div class="w-full sm:w-1/2">
                                    <label class="block text-xs font-semibold text-blue-800 uppercase mb-1">Update Status</label>
                                    <select name="status" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                        <option value="Pending" {{ $applicant->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="For Interview" {{ $applicant->status == 'For Interview' ? 'selected' : '' }}>For Interview</option>
                                        <option value="For Written Exam" {{ $applicant->status == 'For Written Exam' ? 'selected' : '' }}>For Written Exam</option>
                                        <option value="Rejected" {{ $applicant->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                        <option value="Hired" {{ $applicant->status == 'Hired' ? 'selected' : '' }}>Hired</option>
                                    </select>
                                </div>
                                <div class="w-full sm:w-1/2">
                                    <label class="block text-xs font-semibold text-blue-800 uppercase mb-1">Set Interview Date</label>
                                    <input type="date" name="interview_date" value="{{ $applicant->interview_date ? \Carbon\Carbon::parse($applicant->interview_date)->format('Y-m-d') : '' }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
                                </div>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded shadow-sm w-full sm:w-auto transition text-sm">Save</button>
                            </form>
                        </div>

                        <div>
                            <h3 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Professional Background</h3>
                            
                            <div class="space-y-4">
                                <div class="bg-gray-50 p-4 rounded-md border border-gray-100 flex justify-between items-center">
                                    <div>
                                        <span class="block text-gray-500 text-xs uppercase font-bold">Highest Education</span>
                                        <span class="text-sm text-gray-900">{{ $applicant->education ?? 'None' }}</span>
                                    </div>
                                    @if($applicant->proof_of_education)
                                        <a href="{{ asset('storage/' . $applicant->proof_of_education) }}" target="_blank" class="text-xs text-indigo-600 font-bold hover:underline">View Proof</a>
                                    @endif
                                </div>

                                <div class="bg-gray-50 p-4 rounded-md border border-gray-100 flex justify-between items-center">
                                    <div>
                                        <span class="block text-gray-500 text-xs uppercase font-bold">Experience</span>
                                        <span class="text-sm text-gray-900">{{ $applicant->experience_years ?? '0' }} Years</span>
                                    </div>
                                    @if($applicant->proof_of_experience)
                                        <a href="{{ asset('storage/' . $applicant->proof_of_experience) }}" target="_blank" class="text-xs text-indigo-600 font-bold hover:underline">View Proof</a>
                                    @endif
                                </div>

                                <div class="bg-gray-50 p-4 rounded-md border border-gray-100">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="block text-gray-500 text-xs uppercase font-bold">Trainings & Certifications</span>
                                        @if($applicant->proof_of_trainings)
                                            <a href="{{ asset('storage/' . $applicant->proof_of_trainings) }}" target="_blank" class="text-xs text-indigo-600 font-bold hover:underline">View Proof</a>
                                        @endif
                                    </div>
                                    
                                    @if(is_array($applicant->trainings) && count($applicant->trainings) > 0)
                                        <ul class="list-disc list-inside text-sm text-gray-800">
                                            @foreach($applicant->trainings as $training)
                                                <li>{{ $training }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-gray-500 text-sm italic">No trainings declared.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>