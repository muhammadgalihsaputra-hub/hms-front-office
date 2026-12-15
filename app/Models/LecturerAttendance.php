<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LecturerAttendance extends Model
{
    protected $fillable = [
        'user_id',
        'lecturer_name',
        'course_name',
        'class_group',
        'topic',
        'checked_in_at',
        'checked_out_at',
        'notes',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function displayName(): string
    {
        return $this->lecturer_name ?: ($this->user?->name ?? 'Pengajar');
    }
}