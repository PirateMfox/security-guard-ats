<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusUpdatedMail;

class HrController extends Controller
{
    // Ipakita ang tanan nga applicants sa HR Dashboard
    public function index()
    {
        // Gikuha naton ang tanan nga applicants, gina-una ang pinaka-latest
        $applicants = Applicant::latest()->get();
        
        return view('hr.dashboard', compact('applicants'));
    }

    // I-update ang status sang applicant
public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:Pending,For Interview,For Written Exam,Rejected,Hired',
            'remarks' => 'nullable|string|max:1000'
        ]);

        $applicant = Applicant::findOrFail($id);
        
        // I-update ang database
        $applicant->update([
            'status' => $request->status,
            'remarks' => $request->remarks
        ]);

        // I-SEND ANG EMAIL DIRI (Gin-wrap ko sa try-catch para kung mag-error ang email, indi maguba ang system)
        try {
            Mail::to($applicant->email)->send(new StatusUpdatedMail($applicant));
            $message = 'Applicant status updated and email sent successfully!';
        } catch (\Exception $e) {
            $message = 'Status updated, but failed to send email. Check your SMTP settings.';
        }

        return back()->with('success', $message);
    }
}