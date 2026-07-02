<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; // 1. Add this import
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    use HasFactory; // 2. Add this line inside the class

    // Your existing code stays here...
    protected $fillable = [
        'user_id',
        'start_time',
        'end_time',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}