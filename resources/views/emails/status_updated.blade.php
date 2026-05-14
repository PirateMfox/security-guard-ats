<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { background-color: #2563eb; color: white; padding: 10px; text-align: center; border-radius: 5px 5px 0 0; }
        .status { font-size: 18px; font-weight: bold; color: #d97706; }
        .remarks { background-color: #f3f4f6; padding: 15px; border-left: 4px solid #4f46e5; margin-top: 15px; font-style: italic; }
        .footer { margin-top: 20px; font-size: 12px; color: #666; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Application Update</h2>
        </div>
        
        <p>Hi {{ $applicant->first_name }},</p>
        
        <p>This is an update regarding your application for the Security Guard position.</p>
        
        <p>Your current application status is now: <span class="status">{{ $applicant->status }}</span></p>

        @if($applicant->remarks)
            <p><strong>Message from HR:</strong></p>
            <div class="remarks">
                "{{ $applicant->remarks }}"
            </div>
        @endif

        <p>Please log in to your applicant dashboard for more details.</p>

        <p>Best regards,<br>
        <strong>HR Department</strong></p>

        <div class="footer">
            <p>This is an automated message. Please do not reply directly to this email.</p>
        </div>
    </div>
</body>
</html>