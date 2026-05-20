<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('HR / Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative shadow-sm" role="alert">
                    <span class="block sm:inline font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" 
                   class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500 hover:shadow-md transition duration-200 block cursor-pointer {{ !request('status') ? 'ring-2 ring-blue-400 ring-offset-2' : '' }}">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-blue-100 text-blue-500 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Applicants</p>
                            <p class="text-3xl font-bold text-gray-800">{{ $totalApplicants ?? 0 }}</p>
                            @if(!request('status'))
                                <span class="text-[11px] bg-blue-50 text-blue-600 font-medium px-2 py-0.5 rounded-full">Viewing All</span>
                            @endif
                        </div>
                    </div>
                </a>

                <a href="{{ request()->fullUrlWithQuery(['status' => 'Pending']) }}" 
                   class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500 hover:shadow-md transition duration-200 block cursor-pointer {{ request('status') === 'Pending' ? 'ring-2 ring-yellow-400 ring-offset-2' : '' }}">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100 text-yellow-500 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Pending Reviews</p>
                            <p class="text-3xl font-bold text-gray-800">{{ $pendingApplicants ?? 0 }}</p>
                            @if(request('status') === 'Pending')
                                <span class="text-[11px] bg-yellow-50 text-yellow-700 font-medium px-2 py-0.5 rounded-full">Filter Active</span>
                            @endif
                        </div>
                    </div>
                </a>

                <a href="{{ request()->fullUrlWithQuery(['status' => 'Hired']) }}" 
                   class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500 hover:shadow-md transition duration-200 block cursor-pointer {{ request('status') === 'Hired' ? 'ring-2 ring-green-400 ring-offset-2' : '' }}">
                    <div class="flex items-center">
                        <div class="p-3 rounded-full bg-green-100 text-green-500 mr-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Total Hired</p>
                            <p class="text-3xl font-bold text-gray-800">{{ $hiredApplicants ?? 0 }}</p>
                            @if(request('status') === 'Hired')
                                <span class="text-[11px] bg-green-50 text-green-700 font-medium px-2 py-0.5 rounded-full">Filter Active</span>
                            @endif
                        </div>
                    </div>
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <div class="flex flex-col md:flex-row justify-between items-center mb-6 border-b pb-4 gap-4">
                        <div class="flex items-center gap-3">
                            <h3 class="text-xl font-bold text-gray-800">Applicant Screening List</h3>
                        </div>
                        
                        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                            <form action="{{ url()->current() }}" method="GET" class="flex w-full md:w-auto shadow-sm rounded-md overflow-hidden">
                                @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name, email, or LESP..." class="border-gray-300 rounded-l-md focus:border-indigo-500 focus:ring-indigo-500 text-sm py-2 px-3 w-full md:w-64">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 text-sm font-semibold border border-indigo-600 transition">Search</button>
                                @if(request('search') || request('status'))
                                    <a href="{{ url()->current() }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-4 py-2 text-sm font-semibold border border-gray-300 border-l-0 flex items-center justify-center">Clear</a>
                                @endif
                            </form>
                            <a href="{{ route('hr.exportCsv', request()->query()) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold shadow-sm inline-flex items-center transition">
                                Export to Excel
                            </a>
                        </div>
                    </div>

                    <div class="overflow-x-auto rounded-lg border border-gray-200">
                        <table class="min-w-full divide-y divide-gray-200 bg-white">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Applicant Profile</th>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Contact Info</th>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Documents</th>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">201 Files (Hired)</th>
                                    <th class="py-3 px-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Screening Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($applicants as $applicant)
                                    <tr class="hover:bg-gray-50/70 transition-colors">
                                        
                                        <td class="py-4 px-4 text-sm align-top">
                                            <div class="font-bold text-gray-900 text-base">{{ $applicant->first_name }} {{ $applicant->last_name }}</div>
                                            
                                            <div class="flex gap-2 mt-1.5 text-xs text-gray-600">
                                                <span class="bg-gray-100 border border-gray-200 px-1.5 py-0.5 rounded">{{ $applicant->gender ?? 'N/A' }}</span>
                                                <span class="bg-gray-100 border border-gray-200 px-1.5 py-0.5 rounded">{{ $applicant->age ?? 'N/A' }} yrs</span>
                                                <span class="bg-gray-100 border border-gray-200 px-1.5 py-0.5 rounded">{{ $applicant->height ?? 'N/A' }}</span>
                                            </div>
                                            
                                            <span class="text-blue-700 bg-blue-50 px-2 py-0.5 rounded text-[11px] font-semibold block mt-2 w-max border border-blue-200">
                                                LESP: {{ $applicant->license_number ?: 'No LESP' }}
                                            </span>
                                            <span class="text-gray-400 text-[10px] block mt-1">Applied: {{ $applicant->created_at ? $applicant->created_at->format('M d, Y') : 'N/A' }}</span>
                                        </td>
                                        
                                        <td class="py-4 px-4 text-sm align-top">
                                            <span class="block text-gray-800 font-medium">{{ $applicant->contact_number }}</span>
                                            <span class="text-gray-500 text-xs block mt-0.5">{{ $applicant->email }}</span>
                                        </td>
                                        
                                        <td class="py-4 px-4 text-sm align-top space-y-2">
                                            <a href="{{ route('hr.applicant.show', $applicant->id) }}" class="inline-flex w-full justify-center items-center text-white bg-indigo-600 hover:bg-indigo-700 font-semibold text-xs px-2.5 py-1.5 rounded-md transition shadow-sm">
                                                View Full Application
                                            </a>

                                            @if($applicant->resume_path)
                                                <a href="{{ asset('storage/' . $applicant->resume_path) }}" target="_blank" class="inline-flex w-full justify-center items-center text-indigo-700 bg-indigo-50 border border-indigo-200 hover:bg-indigo-100 font-semibold text-xs px-2.5 py-1.5 rounded-md transition shadow-sm">
                                                    View Resume PDF
                                                </a>
                                            @else
                                                <span class="text-gray-400 text-xs italic block text-center mt-1">No Resume Uploaded</span>
                                            @endif
                                        </td>

                                        <td class="py-4 px-4 text-sm align-top">
                                            @if($applicant->status === 'Hired')
                                                <div class="text-xs text-gray-600 space-y-1">
                                                    <div class="flex justify-between">
                                                        <span>NBI:</span> 
                                                        @if($applicant->nbi_clearance) <a href="#" class="text-green-600 font-bold">View</a> @else <span class="text-amber-600">Pending</span> @endif
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span>Medical:</span> 
                                                        @if($applicant->medical_certificate) <a href="#" class="text-green-600 font-bold">View</a> @else <span class="text-amber-600">Pending</span> @endif
                                                    </div>
                                                    <div class="flex justify-between">
                                                        <span>Neuro:</span> 
                                                        @if($applicant->neuro_exam) <a href="#" class="text-green-600 font-bold">View</a> @else <span class="text-amber-600">Pending</span> @endif
                                                    </div>
                                                </div>
                                            @else
                                                <span class="text-gray-400 text-xs italic">For Hired status only</span>
                                            @endif
                                        </td>

                                        <td class="py-4 px-4 text-sm align-top">
                                            <form action="{{ route('hr.updateStatus', $applicant->id) }}" method="POST" class="flex flex-col space-y-2">
                                                @csrf @method('PATCH')
                                                <div class="flex items-center space-x-2">
                                                    <select name="status" class="text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 py-1 w-full">
                                                        <option value="Pending" {{ $applicant->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="For Interview" {{ $applicant->status == 'For Interview' ? 'selected' : '' }}>For Interview</option>
                                                        <option value="Rejected" {{ $applicant->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
                                                        <option value="Hired" {{ $applicant->status == 'Hired' ? 'selected' : '' }}>Hired</option>
                                                    </select>
                                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded text-xs font-semibold shadow-sm">Save</button>
                                                </div>
                                            </form>

                                            @if($applicant->interview_date)
                                                <div class="mt-2 text-xs text-purple-800 bg-purple-50 p-1.5 rounded">
                                                    <strong>📅 {{ \Carbon\Carbon::parse($applicant->interview_date)->format('M d') }}</strong>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-gray-500 text-sm">No applicants found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($applicants, 'links'))
                        <div class="mt-6">
                            {{ $applicants->links() }}
                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>