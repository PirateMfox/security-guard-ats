<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant; // Import naton ang Applicant Model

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
        // 1. I-validate ang mga inputs pati na ang mga bag-o
        $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'suffix' => 'nullable|string|max:10',
            'gender' => 'required|string',
            'height' => 'required|string|max:50',
            'weight' => 'required|string|max:50',
            'license_number' => 'nullable|string|max:255',
            'email' => 'required|email',
            'contact_number' => 'required|string|max:20',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // 2. Setup sang path para sa resume
        $resumePath = null;
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
        }

        // 3. I-save sa database (D1 Applicant Records)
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
            'resume_path' => $resumePath,
            'status' => 'Pending',
        ]);

        // 4. Redirect with success message
        return redirect('/dashboard')->with('success', 'Application submitted successfully! Please wait for further updates from our HR department.');
    }
}