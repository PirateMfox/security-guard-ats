<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('System Audit Trail / Activity Logs') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">System Audit Trail</h3>
                            <p class="text-sm text-gray-500 mt-1">Requirement Compliance Code: <strong>REQ-F005 (Activity Logs)</strong></p>
                        </div>
                        
                        <a href="{{ route('hr.dashboard') ?? url('/hr/dashboard') }}" class="bg-gray-800 hover:bg-gray-700 text-white text-xs font-bold py-2 px-4 rounded transition">
                            ← Back to Dashboard
                        </a>
                    </div>

                    <div class="overflow-x-auto border rounded-lg shadow-sm">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-100 font-bold text-gray-700 uppercase tracking-wider text-xs">
                                <tr>
                                    <th class="px-6 py-3 text-left w-1/5">Date & Time</th>
                                    <th class="px-6 py-3 text-left w-1/4">HR Administrator</th>
                                    <th class="px-6 py-3 text-left w-1/4">Applicant Affected</th>
                                    <th class="px-6 py-3 text-left">Action Details</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-600 bg-white">
                                @forelse($logs as $log)
                                    <tr class="hover:bg-gray-50 transition duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap font-mono text-xs text-gray-500">
                                            {{ $log->created_at->format('M d, Y h:i A') }}
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-semibold text-gray-900">{{ $log->user->name ?? 'Unknown HR' }}</span>
                                            <span class="text-xs text-gray-400 block">ID: {{ $log->user_id }}</span>
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($log->applicant)
                                                <span class="font-medium text-gray-800">{{ $log->applicant->first_name }} {{ $log->applicant->last_name }}</span>
                                                <span class="text-xs text-gray-400 block">{{ $log->applicant->email }}</span>
                                            @else
                                                <span class="text-red-500 italic text-xs">Applicant Record Deleted</span>
                                            @endif
                                        </td>
                                        
                                        <td class="px-6 py-4">
                                            <span class="px-2.5 py-1 bg-indigo-50 border border-indigo-100 text-indigo-700 rounded font-semibold text-xs tracking-wide">
                                                {{ $log->action }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic bg-gray-50">
                                            No system logs recorded yet. Try changing an applicant's status first.
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                    </div>
            </div>

        </div>
    </div>
</x-app-layout>