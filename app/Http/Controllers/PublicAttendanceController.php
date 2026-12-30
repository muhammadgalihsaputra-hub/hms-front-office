<?php

namespace App\Http\Controllers;

use App\Models\LecturerAttendance;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicAttendanceController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $activeSessions = LecturerAttendance::whereNull('checked_out_at')
            ->where('teaching_status', 'mengajar')
            ->orderByDesc('checked_in_at')
            ->get();

        $todayAttendances = LecturerAttendance::whereDate('checked_in_at', $today)
            ->orderByDesc('checked_in_at')
            ->get();

        $instructors = User::whereIn('role', ['admin', 'master', 'dosen'])
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('attendance.public', compact('activeSessions', 'todayAttendances', 'instructors'));
    }

    public function checkIn(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'lecturer_name' => 'nullable|string|max:120',
            'study_program' => 'nullable|string|max:100',
            'course_name' => 'required|string|max:120',
            'class_group' => 'nullable|string|max:60',
            'semester' => 'nullable|string|max:30',
            'teaching_status' => 'nullable|in:mengajar,tidak_mengajar,izin,digantikan',
            'notes' => 'nullable|string|max:255',
        ]);

        $selectedUser = !empty($validated['user_id']) ? User::find($validated['user_id']) : null;
        $lecturerName = trim((string) ($validated['lecturer_name'] ?? ''));
        if ($lecturerName === '' && $selectedUser) {
            $lecturerName = $selectedUser->name;
        }
        if ($lecturerName === '') {
            return back()->withInput()->withErrors(['lecturer_name' => 'Please select an instructor or type a name.']);
        }

        $status = $validated['teaching_status'] ?? 'mengajar';
        $now = Carbon::now();

        LecturerAttendance::create([
            'user_id' => $selectedUser?->id,
            'lecturer_name' => $lecturerName,
            'study_program' => $validated['study_program'] ?: 'Room Division Prodi Perhotelan',
            'course_name' => $validated['course_name'],
            'class_group' => $validated['class_group'] ?? null,
            'semester' => $validated['semester'] ?? null,
            'teaching_status' => $status,
            'checked_in_at' => $now,
            'checked_out_at' => $status === 'mengajar' ? null : $now,
            'duration_minutes' => $status === 'mengajar' ? null : 0,
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('attendance.public')
            ->with('success', $status === 'mengajar'
                ? 'Check-In recorded! Live timer has started.'
                : 'Attendance status recorded successfully.');
    }

    public function checkOut(LecturerAttendance $attendance)
    {
        if ($attendance->checked_out_at) {
            return redirect()->route('attendance.public')->with('info', 'This session is already checked out.');
        }

        $now = Carbon::now();
        $minutes = max(1, (int) $attendance->checked_in_at->diffInMinutes($now));

        $attendance->update([
            'checked_out_at' => $now,
            'duration_minutes' => $minutes,
        ]);

        return redirect()->route('attendance.public')
            ->with('success', 'Check-Out completed (' . $minutes . ' mins recorded).');
    }
}