<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LecturerAttendance extends Model
{
    protected $fillable = [
        'user_id',
        'lecturer_name',
        'study_program',
        'course_name',
        'class_group',
        'semester',
        'topic',
        'checked_in_at',
        'checked_out_at',
        'duration_minutes',
        'notes',
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'duration_minutes' => 'integer',
    ];

    public function displayName(): string
    {
        return $this->lecturer_name ?: ($this->user->name ?? ($this->lecturer->name ?? 'Pengajar'));
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lecturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getFormattedDurationAttribute(): string
    {
        $mins = (int) ($this->duration_minutes ?? 0);
        if ($mins <= 0 && $this->checked_in_at && $this->checked_out_at) {
            $mins = max(1, (int) $this->checked_in_at->diffInMinutes($this->checked_out_at));
        }
        if ($mins <= 0) {
            return 'Sedang berlangsung';
        }
        $jam = intdiv($mins, 60);
        $sisaMenit = $mins % 60;
        if ($jam > 0 && $sisaMenit > 0) {
            return "{$jam} Jam {$sisaMenit} Menit ({$mins} mnt)";
        }
        if ($jam > 0) {
            return "{$jam} Jam ({$mins} mnt)";
        }
        return "{$mins} Menit";
    }
}