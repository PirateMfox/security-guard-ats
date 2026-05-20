<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Applicant;
use App\Models\AuditLog; 
use Illuminate\Support\Facades\Mail;
use App\Mail\StatusUpdatedMail;
use Illuminate\Support\Facades\Storage;
use Exception;

class HrController extends Controller
{
    public function index(Request $request)
    {
        $query = Applicant::query();

        // 1. Search logic
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // 2. Filter status via summary cards
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // 3. Sorting system
        $sort_by = $request->get('sort_by', 'created_at');
        $order = $request->get('order', 'desc');
        $query->orderBy($sort_by, $order);

        // Paginate entries
        $applicants = $query->paginate(10);

        // Card metrics
        $totalApplicants = Applicant::count();
        $pendingApplicants = Applicant::where('status', 'Pending')->count();
        $hiredApplicants = Applicant::where('status', 'Hired')->count();

        return view('hr.dashboard', compact(
            'applicants', 
            'totalApplicants', 
            'pendingApplicants', 
            'hiredApplicants'
        ));
    }

    /**
     * >>> GINDUGANG: Ipakita ang bilog nga Application Profile sang Aplikante <<<
     */
    public function show($id)
    {
        $applicant = Applicant::findOrFail($id);
        return view('hr.show', compact('applicant'));
    }

    public function updateStatus(Request $request, $id)
    {
        // Gindugang ang interview_date sa validation para sa show.blade.php form
        $request->validate([
            'status' => 'required|string|in:Pending,For Interview,For Written Exam,Rejected,Hired',
            'remarks' => 'nullable|string|max:1000',
            'interview_date' => 'nullable|date' 
        ]);

        $applicant = Applicant::findOrFail($id);
        $oldStatus = $applicant->status;
        $newStatus = $request->status;

        // I-update ang status, remarks, lakip ang interview_date kon may gin-pili
        $applicant->update([
            'status' => $newStatus,
            'remarks' => $request->remarks,
            'interview_date' => $request->filled('interview_date') ? $request->interview_date : $applicant->interview_date
        ]);

        if ($oldStatus !== $newStatus) {
            AuditLog::create([
                'user_id' => auth()->id(), 
                'applicant_id' => $applicant->id, 
                'action' => "Changed status from '{$oldStatus}' to '{$newStatus}'"
            ]);
        }

        try {
            Mail::to($applicant->email)->send(new StatusUpdatedMail($applicant));
            $message = 'Applicant status updated, action logged, and email sent successfully!';
        } catch (Exception $e) {
            $message = 'Status updated and logged, but failed to send email. Check your SMTP configuration.';
        }

        return back()->with('success', $message);
    }

    /**
     * I-generate ang CSV Report
     */
    public function exportCsv(Request $request)
    {
        $query = Applicant::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $allowedSortColumns = ['first_name', 'last_name', 'email', 'status', 'created_at'];
        $sortBy = in_array($request->query('sort_by'), $allowedSortColumns) ? $request->query('sort_by') : 'created_at';
        $order = in_array($request->query('order'), ['asc', 'desc']) ? $request->query('order') : 'desc';
        
        $applicants = $query->orderBy($sortBy, $order)->get();
        $fileName = 'applicants_report_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['First Name', 'Last Name', 'Email', 'Contact Number', 'Gender', 'Height', 'Weight', 'LESP License', 'Status', 'Date Applied'];

        $callback = function() use ($applicants, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($applicants as $applicant) {
                fputcsv($file, [
                    $applicant->first_name,
                    $applicant->last_name,
                    $applicant->email,
                    $applicant->contact_number,
                    $applicant->gender,
                    $applicant->height,
                    $applicant->weight,
                    $applicant->license_number ?: 'N/A',
                    $applicant->status,
                    $applicant->created_at ? $applicant->created_at->format('M d, Y h:i A') : 'N/A',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Ipakita ang System Audit Trails / Activity Logs
     */
    public function activityLogs()
    {
        $logs = AuditLog::with(['user', 'applicant'])->latest()->get();
        return view('hr.logs', compact('logs'));
    }

    /**
     * I-set ukon i-edit ang Interview Schedule sang Aplikante
     */
    public function scheduleInterview(Request $request, $id)
    {
        $request->validate([
            'interview_date'  => 'required|date|after_or_equal:today',
            'interview_time'  => 'required',
            'interview_venue' => 'required|string|max:255',
        ]);

        $applicant = Applicant::findOrFail($id);

        $applicant->update([
            'interview_date'  => $request->interview_date,
            'interview_time'  => $request->interview_time,
            'interview_venue' => $request->interview_venue,
            'status'          => 'For Interview'
        ]);

        AuditLog::create([
            'user_id'      => auth()->id(),
            'applicant_id' => $applicant->id,
            'action'       => "Scheduled interview on {$request->interview_date} at {$request->interview_time} at venue: {$request->interview_venue}"
        ]);

        try {
            Mail::to($applicant->email)->send(new StatusUpdatedMail($applicant));
            $successMsg = 'Interview schedule saved, logged, and notification email sent!';
        } catch (Exception $e) {
            $successMsg = 'Interview schedule saved and logged, but failed to send email notification.';
        }

        return back()->with('success', $successMsg);
    }

    /**
     * I-reject kag papason ang peke ukon guba nga 201 Requirement Files
     */
    public function rejectFile(Applicant $applicant, $file_type)
    {
        $validFiles = ['nbi_clearance', 'medical_certificate', 'neuro_exam'];

        if (!in_array($file_type, $validFiles)) {
            return back()->with('error', 'Invalid file type.');
        }

        if ($applicant->$file_type && Storage::disk('public')->exists($applicant->$file_type)) {
            Storage::disk('public')->delete($applicant->$file_type);
        }

        $cleanFileName = str_replace('_', ' ', ucwords($file_type));
        AuditLog::create([
            'user_id'      => auth()->id(),
            'applicant_id' => $applicant->id,
            'action'       => "Rejected uploaded document: {$cleanFileName}"
        ]);

        $applicant->update([
            $file_type => null
        ]);

        return back()->with('success', "{$cleanFileName} has been rejected. The applicant can now upload a replacement.");
    }
}