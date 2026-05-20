<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Application Form') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-8 text-gray-900">
                    <div class="flex items-center gap-3 mb-6 border-b border-gray-200 pb-4">
                        <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <h3 class="text-2xl font-bold text-gray-800">Submit Your Requirements</h3>
                    </div>

                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-md shadow-sm">
                            <strong class="font-bold flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Please fix the following errors:
                            </strong>
                            <ul class="list-disc ml-6 text-sm space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ url('/apply') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                        @csrf

                        <div class="bg-gray-50 p-6 rounded-lg border border-gray-100">
                            <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                <span class="bg-indigo-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                                Personal Information
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label for="first_name" class="block text-sm font-semibold text-gray-700">First Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="first_name" id="first_name" required value="{{ old('first_name') }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>

                                <div>
                                    <label for="middle_name" class="block text-sm font-semibold text-gray-700">Middle Name</label>
                                    <input type="text" name="middle_name" id="middle_name" placeholder="Optional" value="{{ old('middle_name') }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>

                                <div>
                                    <label for="last_name" class="block text-sm font-semibold text-gray-700">Last Name <span class="text-red-500">*</span></label>
                                    <input type="text" name="last_name" id="last_name" required value="{{ old('last_name') }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>

                                <div>
                                    <label for="suffix" class="block text-sm font-semibold text-gray-700">Suffix (e.g., Jr., III)</label>
                                    <input type="text" name="suffix" id="suffix" placeholder="Optional" value="{{ old('suffix') }}"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg border border-gray-100">
                            <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                <span class="bg-indigo-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">2</span>
                                Physical & Security Profile
                            </h4>
                            <div class="bg-blue-50 border border-blue-200 p-3 mb-5 rounded text-sm text-blue-800 flex gap-2 items-start">
                                <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span><strong>Note:</strong> Physical profiles are evaluated automatically by our screening engine based on the agency's strict minimum requirements.</span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                                <div>
                                    <label for="gender" class="block text-sm font-semibold text-gray-700">Gender <span class="text-red-500">*</span></label>
                                    <select name="gender" id="gender" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="" disabled {{ old('gender') ? '' : 'selected' }}>Select Gender</option>
                                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="height" class="block text-sm font-semibold text-gray-700">Height (cm) <span class="text-red-500">*</span></label>
                                    <div class="relative mt-1 rounded-md shadow-sm">
                                        <input type="number" name="height" id="height" required min="140" max="220" placeholder="e.g., 165" value="{{ old('height') }}"
                                            class="block w-full border-gray-300 rounded-md pr-10 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                            <span class="text-gray-500 text-xs font-bold">cm</span>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="weight" class="block text-sm font-semibold text-gray-700">Weight (kg) <span class="text-red-500">*</span></label>
                                    <div class="relative mt-1 rounded-md shadow-sm">
                                        <input type="number" name="weight" id="weight" required min="40" max="150" placeholder="e.g., 65" value="{{ old('weight') }}"
                                            class="block w-full border-gray-300 rounded-md pr-10 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                                            <span class="text-gray-500 text-xs font-bold">kg</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="license_number" class="block text-sm font-semibold text-gray-700">Security Guard License (LESP)</label>
                                <input type="text" name="license_number" id="license_number" placeholder="Leave blank if none / not yet licensed" value="{{ old('license_number') }}"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    A valid LESP license grants higher points in the initial screening phase.
                                </p>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg border border-gray-100">
                            <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                <span class="bg-indigo-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">3</span>
                                Qualifications & Experience
                            </h4>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                                <div>
                                    <label for="education" class="block text-sm font-semibold text-gray-700">Highest Educational Attainment <span class="text-red-500">*</span></label>
                                    <select name="education" id="education" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="" disabled {{ old('education') ? '' : 'selected' }}>Select Education Level</option>
                                        <option value="High School Graduate" {{ old('education') == 'High School Graduate' ? 'selected' : '' }}>High School / Senior High Graduate</option>
                                        <option value="College Level" {{ old('education') == 'College Level' ? 'selected' : '' }}>College Level (Undergraduate)</option>
                                        <option value="Vocational Graduate" {{ old('education') == 'Vocational Graduate' ? 'selected' : '' }}>Vocational / Short Course Graduate</option>
                                        <option value="College Graduate" {{ old('education') == 'College Graduate' ? 'selected' : '' }}>College Graduate (Bachelor's Degree)</option>
                                    </select>
                                    
                                    <div class="mt-3 p-3 bg-white border border-dashed border-gray-300 rounded-md">
                                        <label for="proof_of_education" class="block text-xs font-semibold text-gray-600 mb-1">Attach Proof (Diploma / TOR)</label>
                                        <input type="file" name="proof_of_education" id="proof_of_education" accept=".pdf,.jpeg,.jpg,.png"
                                            class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                    </div>
                                </div>

                                <div>
                                    <label for="experience_years" class="block text-sm font-semibold text-gray-700">Years of Experience as Security Guard <span class="text-red-500">*</span></label>
                                    <select name="experience_years" id="experience_years" required class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                        <option value="" disabled {{ old('experience_years') ? '' : 'selected' }}>Select Experience Level</option>
                                        <option value="No Experience" {{ old('experience_years') == 'No Experience' ? 'selected' : '' }}>No Experience (Trainee)</option>
                                        <option value="Less than 1 year" {{ old('experience_years') == 'Less than 1 year' ? 'selected' : '' }}>Less than 1 year</option>
                                        <option value="1 to 3 years" {{ old('experience_years') == '1 to 3 years' ? 'selected' : '' }}>1 to 3 years</option>
                                        <option value="3 to 5 years" {{ old('experience_years') == '3 to 5 years' ? 'selected' : '' }}>3 to 5 years</option>
                                        <option value="More than 5 years" {{ old('experience_years') == 'More than 5 years' ? 'selected' : '' }}>More than 5 years</option>
                                    </select>

                                    <div class="mt-3 p-3 bg-white border border-dashed border-gray-300 rounded-md">
                                        <label for="proof_of_experience" class="block text-xs font-semibold text-gray-600 mb-1">Attach Proof (COE)</label>
                                        <input type="file" name="proof_of_experience" id="proof_of_experience" accept=".pdf,.jpeg,.jpg,.png"
                                            class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Special Trainings & Certifications (Check all that apply)</label>
                                <div class="bg-white p-4 border border-gray-200 rounded-md grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="trainings[]" value="First Aid / CPR" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                        {{ (is_array(old('trainings')) && in_array('First Aid / CPR', old('trainings'))) ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">First Aid / CPR Certification</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="trainings[]" value="Marksmanship" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                        {{ (is_array(old('trainings')) && in_array('Marksmanship', old('trainings'))) ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">Firearms / Marksmanship Training</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="trainings[]" value="VIP Protection" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                        {{ (is_array(old('trainings')) && in_array('VIP Protection', old('trainings'))) ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">VIP Protection Course</span>
                                    </label>
                                    <label class="inline-flex items-center">
                                        <input type="checkbox" name="trainings[]" value="Aviation Security" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                                        {{ (is_array(old('trainings')) && in_array('Aviation Security', old('trainings'))) ? 'checked' : '' }}>
                                        <span class="ml-2 text-sm text-gray-700">Aviation / Port Security (AVSEC)</span>
                                    </label>
                                </div>
                                
                                <div class="p-3 bg-white border border-dashed border-gray-300 rounded-md max-w-md">
                                    <label for="proof_of_trainings" class="block text-xs font-semibold text-gray-600 mb-1">Attach Compiled Training Certificates</label>
                                    <input type="file" name="proof_of_trainings" id="proof_of_trainings" accept=".pdf,.jpeg,.jpg,.png"
                                        class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg border border-gray-100">
                            <h4 class="font-bold text-lg text-gray-800 mb-4 flex items-center gap-2">
                                <span class="bg-indigo-600 text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">4</span>
                                Contact & Documentation
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
                                <div>
                                    <label for="email" class="block text-sm font-semibold text-gray-700">Email Address</label>
                                    <div class="relative mt-1">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                        </div>
                                        <input type="email" name="email" id="email" value="{{ Auth::user()->email }}" required readonly
                                            class="block w-full pl-10 border-gray-300 rounded-md shadow-sm bg-gray-100 text-gray-600 text-sm cursor-not-allowed">
                                    </div>
                                </div>

                                <div>
                                    <label for="contact_number" class="block text-sm font-semibold text-gray-700">Contact Number <span class="text-red-500">*</span></label>
                                    <div class="relative mt-1">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                        </div>
                                        <input type="text" name="contact_number" id="contact_number" required placeholder="e.g., 09123456789" value="{{ old('contact_number') }}"
                                            class="block w-full pl-10 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div class="border-2 border-dashed border-indigo-200 bg-white p-5 rounded-lg text-center transition hover:border-indigo-400">
                                    <svg class="mx-auto h-10 w-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                    <label for="resume" class="block text-sm font-semibold text-gray-800 mb-1 cursor-pointer">Resume / CV <span class="text-red-500">*</span></label>
                                    <p class="text-xs text-gray-500 mb-3">PDF, DOC, DOCX (Max: 2MB)</p>
                                    <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" required
                                        class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                </div>

                                <div class="border-2 border-dashed border-indigo-200 bg-white p-5 rounded-lg text-center transition hover:border-indigo-400">
                                    <svg class="mx-auto h-10 w-10 text-gray-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-5l-2-3z"></path></svg>
                                    <label for="birth_certificate" class="block text-sm font-semibold text-gray-800 mb-1 cursor-pointer">PSA Birth Certificate <span class="text-red-500">*</span></label>
                                    <p class="text-xs text-gray-500 mb-3">PDF, JPG, JPEG, PNG (Max: 2MB)</p>
                                    <input type="file" name="birth_certificate" id="birth_certificate" accept=".pdf,.jpeg,.jpg,.png" required
                                        class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 flex items-center justify-end border-t border-gray-200">
                            <button type="submit"
                                class="inline-flex items-center px-8 py-3.5 bg-gray-900 border border-transparent rounded-md font-bold text-sm text-white uppercase tracking-wider hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow-lg">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Submit & Run Screening
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>