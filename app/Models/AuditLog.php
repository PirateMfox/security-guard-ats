<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'applicant_id',
        'action',
    ];

    // Connection sa HR / Admin nga nag log-in
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Connection sa Applicant
    public function applicant()
    {
        return $this->belongsTo(Applicant::class);
    }
}