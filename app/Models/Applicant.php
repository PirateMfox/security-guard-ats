<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    use HasFactory;

    // Idugang ang mga bag-o nga fields diri!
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
        'remarks', // Gindugang ta di boss
    ];
}