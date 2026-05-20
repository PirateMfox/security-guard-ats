<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Confirmation - {{ $application->first_name }} {{ $application->last_name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans p-6" onload="window.print()">

    <div class="max-w-3xl mx-auto bg-white p-10 border border-gray-300 shadow-sm">
        
        <div class="text-center border-b-2 border-gray-800 pb-6 mb-6">
            <h1 class="text-3xl font-black uppercase tracking-wider">Security Guard Recruitment System</h1>
            <p class="text-gray-600 mt-1">Official Proof of Submission</p>
        </div>

        <div class="flex justify-between items-center bg-gray-50 p-4 border border-gray-200 mb-8 rounded">
            <div>
                <p class="text-xs text-gray-500 uppercase font-bold">Application ID</p>
                <p class="text-lg font-mono font-bold text-gray-900">SGRS-{{ str_pad($application->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs text-gray-500 uppercase font-bold">Current Status</p>
                <p class="text-lg font-bold text-gray-900 uppercase">{{ $application->status }}</p>
            </div>
        </div>

        <h2 class="text-lg font-bold border-b border-gray-300 pb-2 mb-4 uppercase">Applicant Information</h2>
        
        <table class="w-full text-left mb-8 border-collapse">
            <tbody>
                <tr class="border-b border-gray-100">
                    <td class="py-2 text-sm text-gray-600 w-1/3">Full Name:</td>
                    <td class="py-2 font-semibold">{{ $application->first_name }} {{ $application->middle_name }} {{ $application->last_name }} {{ $application->suffix }}</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-2 text-sm text-gray-600">Gender:</td>
                    <td class="py-2 font-semibold">{{ $application->gender }}</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-2 text-sm text-gray-600">Height / Weight:</td>
                    <td class="py-2 font-semibold">{{ $application->height }} cm / {{ $application->weight }} kg</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-2 text-sm text-gray-600">Contact Number:</td>
                    <td class="py-2 font-semibold">{{ $application->contact_number }}</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-2 text-sm text-gray-600">Email Address:</td>
                    <td class="py-2 font-semibold">{{ $application->email }}</td>
                </tr>
                <tr class="border-b border-gray-100">
                    <td class="py-2 text-sm text-gray-600">LESP License No:</td>
                    <td class="py-2 font-semibold">{{ $application->license_number ?: 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="py-2 text-sm text-gray-600">Date Applied:</td>
                    <td class="py-2 font-semibold">{{ $application->created_at->format('F d, Y h:i A') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="mt-12 text-sm text-gray-500 text-justify">
            <p><strong>Certification:</strong> This document serves as a system-generated proof of submission for the Security Guard Recruitment System. Keep this document or save it as a PDF for your future reference.</p>
        </div>

        <div class="mt-8 pt-4 border-t border-gray-200 text-center no-print">
            <button onclick="window.print()" class="bg-gray-800 text-white px-6 py-2 rounded shadow hover:bg-gray-700 font-bold">Print Document Again</button>
            <button onclick="window.close()" class="text-gray-600 hover:text-gray-900 ml-4">Close Window</button>
        </div>

    </div>

</body>
</html>