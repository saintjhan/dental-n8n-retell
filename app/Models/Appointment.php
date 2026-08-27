<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'phone',
        'country_code',
        'email',
        'service',
        'scheduled_at',
        'status',
        'source',
        'notes',
        'call_id',
        'event_id',
        'reminder_sent_at'
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'reminder_sent_at' => 'datetime'
    ];
}
