<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant; 
use Illuminate\Support\Facades\Storage; // DUGANG: Import para makapag-delete sang daan nga files

class ApplicantController extends Controller
{
    // 1. Ipakita ang form sa applicant
    public function create()
    {
        return view('applicants.create');
    }

    // 2. I-save ang data halin sa form pakadto sa Database (D1)
    public function store(Request $request)
    {
        // 1. I-validate ang mga inputs (Gindugang ang proof fields sa validation)
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'gender' => 'required|string|in:Male,Female',
            'height' => 'required|numeric', 
            'weight' => 'required|numeric', 
            'license_number' => 'nullable|string|max:255',
            'email' => 'required|email',
            'contact_number' => 'required|string|max:20',
            'resume' => 'required|file|mimes:pdf,doc,docx,jpeg,png|max:2048',
            
            // BAG-O: Validation para sa PSA Birth Certificate
            'birth_certificate' => 'required|file|mimes:pdf,jpeg,png,jpg|max:2048',
            
            // BAG-O: Gindugang para sa automatic screening fields
            'education' => 'required|string|max:255',
            'experience_years' => 'required|string|max:255',
            'trainings' => 'nullable|array',

            // BAG-O: Validation para sa mga Proof Uploads (optional lang anay in case wala sila ma-upload, pero gina-check ang format kon may ara)
            'proof_of_education' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'proof_of_experience' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
            'proof_of_trainings' => 'nullable|file|mimes:pdf,jpeg,png,jpg|max:2048',
        ]);

        // 2. Setup sang path para sa resume, birth cert, kag sa mga proofs
        $resumePath = $request->hasFile('resume') ? $request->file('resume')->store('resumes', 'public') : null;
        $birthCertPath = $request->hasFile('birth_certificate') ? $request->file('birth_certificate')->store('birth_certificates', 'public') : null; // <--- GIDUGANG DIRI BOSS
        
        $proofEdu = $request->hasFile('proof_of_education') ? $request->file('proof_of_education')->store('proofs', 'public') : null;
        $proofExp = $request->hasFile('proof_of_experience') ? $request->file('proof_of_experience')->store('proofs', 'public') : null;
        $proofTrainings = $request->hasFile('proof_of_trainings') ? $request->file('proof_of_trainings')->store('proofs', 'public') : null;

        // 3. REQ-F002: AUTOMATED SCREENING ENGINE ⚙️ WITH HR VERIFICATION
        $score = 0;
        $status = 'Pending';
        $remarks = '';
        $isRejected = false;

        // Rule A: Check Minimum Height Criteria based on PNP-SOSIA Standards (Male: 162cm, Female: 157cm)
        if ($request->gender == 'Male' && $request->height < 162) {
            $isRejected = true;
            $remarks = "Auto-Rejected: Height (" . $request->height . " cm) does not meet the minimum 162 cm requirement for male security guards.";
        } elseif ($request->gender == 'Female' && $request->height < 157) {
            $isRejected = true;
            $remarks = "Auto-Rejected: Height (" . $request->height . " cm) does not meet the minimum 157 cm requirement for female security guards.";
        }

        // Rule B: Scoring System (Kon nakapasar sa Height)
        if (!$isRejected) {
            // 1. Education Points (Max 30)
            if ($request->education == 'College Graduate') $score += 30;
            elseif (in_array($request->education, ['College Level', 'Vocational Graduate'])) $score += 20;
            else $score += 10;

            // 2. Experience Points (Max 30)
            if ($request->experience_years == 'More than 5 years') $score += 30;
            elseif ($request->experience_years == '3 to 5 years') $score += 25;
            elseif ($request->experience_years == '1 to 3 years') $score += 15;
            elseif ($request->experience_years == 'Less than 1 year') $score += 10;
            else $score += 5;

            // 3. License Points (Max 20)
            if (!empty($request->license_number)) {
                $score += 20; 
            }

            // 4. Trainings Points (Max 20)
            if (!empty($request->trainings)) {
                $score += count($request->trainings) * 5;
            }

            // C. Decision Logic (Passing score: 50 points)
            if ($score >= 50) {
                // STATUS IS NOW "For HR Verification" INSTED OF "For Interview"
                $status = 'For HR Verification';
                $remarks = "Auto-Passed (Score: {$score}/100): Applicant meets initial qualifications. Pending HR verification of uploaded documents and certificates.";
            } else {
                $status = 'Rejected';
                $remarks = "Auto-Rejected (Score: {$score}/100): Applicant did not meet the minimum qualification points (50 points).";
            }
        } else {
            $status = 'Rejected';
        }

        // 4. I-save sa database (D1 Applicant Records) upod ang resulta sang Automated Screening kag mga Proofs
        Applicant::create([
            'user_id' => auth()->id(),
            'first_name' => $request->first_name,
            'middle_name' => $request->middle_name,
            'last_name' => $request->last_name,
            'suffix' => $request->suffix,
            'gender' => $request->gender,
            'height' => $request->height,
            'weight' => $request->weight,
            'license_number' => $request->license_number,
            'email' => $request->email,
            'contact_number' => $request->contact_number,
            
            // Files kag Mga Paths
            'resume_path' => $resumePath,
            'birth_certificate_path' => $birthCertPath, // <--- GIDUGANG DIRI BOSS
            
            'status' => $status,   // System generated status
            'remarks' => $remarks, // System generated remarks
            
            // Gindugang nga screening data
            'education' => $request->education,
            'experience_years' => $request->experience_years,
            'trainings' => $request->trainings ?? [], 
            
            // Mga file paths para sa mga proofs
            'proof_of_education' => $proofEdu,
            'proof_of_experience' => $proofExp,
            'proof_of_trainings' => $proofTrainings,
        ]);

        // 5. Redirect with success message
        return redirect('/dashboard')->with('success', 'Application submitted successfully! Please wait for HR to verify your attached certificates.');
    }

    public function uploadDocuments(Request $request)
    {
        // Gin-set sa 2MB (2048) kag gindugang ang mimes checking
        $request->validate([
            'nbi_clearance' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'medical_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'neuro_exam' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $application = Applicant::where('user_id', auth()->id())->firstOrFail();

        // I-check kag i-save ang NBI
        if ($request->hasFile('nbi_clearance')) {
            if ($application->nbi_clearance && Storage::disk('public')->exists($application->nbi_clearance)) {
                Storage::disk('public')->delete($application->nbi_clearance);
            }
            $application->nbi_clearance = $request->file('nbi_clearance')->store('documents', 'public');
        }

        // I-check kag i-save ang Medical
        if ($request->hasFile('medical_certificate')) {
            if ($application->medical_certificate && Storage::disk('public')->exists($application->medical_certificate)) {
                Storage::disk('public')->delete($application->medical_certificate);
            }
            $application->medical_certificate = $request->file('medical_certificate')->store('documents', 'public');
        }

        // I-check kag i-save ang Neuro
        if ($request->hasFile('neuro_exam')) {
            if ($application->neuro_exam && Storage::disk('public')->exists($application->neuro_exam)) {
                Storage::disk('public')->delete($application->neuro_exam);
            }
            $application->neuro_exam = $request->file('neuro_exam')->store('documents', 'public');
        }

        $application->save();

        return back()->with('success', 'Requirements uploaded successfully!');
    }

    public function printConfirmation($id)
    {
        $application = \App\Models\Applicant::where('id', $id)
                        ->where('user_id', auth()->id())
                        ->firstOrFail();

        return view('applicants.confirmation', compact('application'));
    }
}