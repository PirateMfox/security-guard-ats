<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'gender',
        'height',
        'weight',
        'license_number',
        'email',
        'contact_number',
        'resume_path',
        'status',
        'remarks',
        'nbi_clearance',
        'medical_certificate',
        'neuro_exam',
        'interview_date',
        'interview_time',
        'interview_venue',
        // ==========================================
        // MGA BAG-O NGA FIELDS PARA SA SCREENING
        // ==========================================
        'education',
        'experience_years',
        'trainings',
        'proof_of_education',
        'proof_of_experience',
        'proof_of_trainings',
        'birth_certificate_path', // <--- GIDUGANG NATON INI DIRI BOSS
    ]; 

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'interview_date' => 'date',
            'interview_time' => 'datetime',
            // Importante ini para ma-save sang insakto ang multiple checkmarks halin sa form
            'trainings' => 'array', 
        ];
    }
}