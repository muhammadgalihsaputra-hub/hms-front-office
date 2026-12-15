<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LecturerAttendance extends Model
{
    use \App\Models\Concerns\HasAppModeScope;

    use HasFactory;

    protected $fillable = [
        'user_id',
        'lecturer_name',
        'study_program',
        'course_name',
        'class_group',
        'semester',
        'topic',
        'teaching_status',
        'checked_in_at',
        'checked_out_at',
        'duration_minutes',
        'notes',
        'is_practice',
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

            public function statusLabel(): string
    {
        $st = $this->teaching_status ?? 'mengajar';
        if (in_array($st, ['mengajar', 'selesai'], true)) {
            return $this->checked_out_at ? 'Sudah Beres Mengajar' : 'Masih Mengajar';
        }
        return match ($st) {
            'tidak_mengajar' => 'Tidak Mengajar',
            'izin' => 'Izin / Tugas',
            'digantikan' => 'Digantikan',
            default => 'Sudah Beres Mengajar',
        };
    }

    public function getFormattedDurationAttribute(): string
    {
        $mins = (int) ($this->duration_minutes ?? 0);
        if ($mins <= 0 && $this->checked_in_at && $this->checked_out_at) {
            $mins = max(1, (int) $this->checked_in_at->diffInMinutes($this->checked_out_at));
        }
        if ($mins <= 0) {
            return '-';
        }
        $h = intdiv($mins, 60);
        $m = $mins % 60;
        if ($h > 0 && $m > 0) {
            return "{$h} Jam {$m} Menit";
        }
        if ($h > 0) {
            return "{$h} Jam";
        }
        return "{$m} Menit";
    }
}