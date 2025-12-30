<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'P_name', 'P_email', 'P_phone', 'P_date', 'P_department',
        'doctor_id', 'doctor_availability_id', 'message'
    ];

    // public function doctor()
    // {
    //     return $this->belongsTo(\App\Models\Doctor::class);
    // }

    // Doctor relation
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');  // foreign key correct
    }

    // Availability relation
    public function availability()
    {
        return $this->belongsTo(DoctorAvailability::class, 'doctor_availability_id'); // foreign key correct
    }
}
