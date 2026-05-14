<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('HR / Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-bold mb-4 border-b pb-2">Applicant List</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Name</th>
                                    <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Contact</th>
                                    <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Date Applied</th>
                                    <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Resume</th>
                                    <th class="py-2 px-4 border-b text-left text-sm font-semibold text-gray-700">Status & Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($applicants as $applicant)
                                    <tr class="hover:bg-gray-50">
                                        <td class="py-3 px-4 border-b text-sm">
                                            <strong>{{ $applicant->first_name }} {{ $applicant->last_name }}</strong><br>
                                            <span class="text-gray-500 text-xs">LESP: {{ $applicant->license_number ?: 'N/A' }}</span>
                                        </td>
                                        <td class="py-3 px-4 border-b text-sm">
                                            {{ $applicant->contact_number }}<br>
                                            <span class="text-gray-500 text-xs">{{ $applicant->email }}</span>
                                        </td>
                                        <td class="py-3 px-4 border-b text-sm">
                                            {{ $applicant->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="py-3 px-4 border-b text-sm">
                                            @if($applicant->resume_path)
                                                <a href="{{ asset('storage/' . $applicant->resume_path) }}" target="_blank" class="text-indigo-600 hover:underline text-xs font-bold">View File</a>
                                            @else
                                                <span class="text-gray-400 text-xs">No File</span>
                                            @endif
                                        </td>
                                        <td class="py-3 px-4 border-b text-sm">
<form action="{{ route('hr.updateStatus', $applicant->id) }}" method="POST" class="flex flex-col space-y-2">
    @csrf
    @method('PATCH')
    
    <div class="flex items-center space-x-2">
        <select name="status" class="text-sm border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 w-full">
            <option value="Pending" {{ $applicant->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="For Interview" {{ $applicant->status == 'For Interview' ? 'selected' : '' }}>For Interview</option>
            <option value="For Written Exam" {{ $applicant->status == 'For Written Exam' ? 'selected' : '' }}>For Written Exam</option>
            <option value="Rejected" {{ $applicant->status == 'Rejected' ? 'selected' : '' }}>Rejected</option>
            <option value="Hired" {{ $applicant->status == 'Hired' ? 'selected' : '' }}>Hired</option>
        </select>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1 rounded text-xs font-semibold">
            Save
        </button>
    </div>
    
    <input type="text" name="remarks" value="{{ $applicant->remarks }}" placeholder="Add instructions/remarks..." class="text-xs border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 py-1 w-full">
</form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-4 text-center text-gray-500">No applicants found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>