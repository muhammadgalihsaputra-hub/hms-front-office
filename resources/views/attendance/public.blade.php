<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instructor Teaching Attendance — PMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased">
    <header class="bg-emerald-950 text-white shadow-md">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-lg font-extrabold tracking-tight">Instructor Teaching Attendance</h1>
                <p class="text-xs text-emerald-200/90">PMS &bull; Room Division Prodi Perhotelan &bull; Public Access (No Login Required)</p>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl bg-emerald-800 hover:bg-emerald-700 text-xs font-bold border border-emerald-600/50 transition">
                &larr; Back to Login
            </a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-6 space-y-6">
        @if(session('success'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                {{ session('success') }}
            </div>
        @endif
        @if(session('info'))
            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                {{ session('info') }}
            </div>
        @endif
        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- LIVE MONITOR --}}
        <section class="bg-emerald-950 text-white rounded-2xl p-5 shadow-sm border border-emerald-800">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <div>
                    <h2 class="text-sm font-extrabold uppercase tracking-wider text-amber-300">
                        Live Monitor: Active Instructors ({{ $activeSessions->count() }})
                    </h2>
                    <p class="text-[11px] text-emerald-200/80">Click <strong>Check-Out Now</strong> when teaching ends (final &amp; locked).</p>
                </div>
                <span id="live-clock" class="px-3 py-1 rounded-lg bg-emerald-900 border border-emerald-700 text-xs font-mono text-amber-300"></span>
            </div>

            @if($activeSessions->isEmpty())
                <div class="p-4 rounded-xl bg-emerald-900/50 border border-emerald-800 text-center text-xs text-emerald-200/80">
                    All instructor sessions today have checked out. No active class right now.
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($activeSessions as $act)
                        <div class="p-4 rounded-xl bg-emerald-900/70 border border-emerald-700/80 flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-sm text-white">{{ $act->lecturer_name ?: ($act->user?->name ?? 'Instructor') }}</div>
                                <div class="text-[11px] text-emerald-200">{{ $act->course_name }} @if($act->class_group) &bull; Class {{ $act->class_group }} @endif</div>
                                <div class="text-[11px] text-amber-300 mt-1">Check-In: {{ $act->checked_in_at?->format('H:i') }} WIB</div>
                            </div>
                            <form method="POST" action="{{ route('attendance.public.checkout', $act) }}" onsubmit="return confirm('Confirm final Check-Out for this session?');">
                                @csrf
                                <button type="submit" class="px-3.5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-extrabold transition shadow-sm">
                                    Check-Out Now
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- FORM CHECK-IN --}}
            <section class="lg:col-span-5 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <h2 class="text-sm font-extrabold text-slate-900 mb-1">Attendance Check-In</h2>
                <p class="text-xs text-slate-500 mb-4">Record a new teaching session without signing in.</p>

                <form method="POST" action="{{ route('attendance.public.checkin') }}" class="space-y-3.5">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Attendance Status</label>
                        <select name="teaching_status" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold focus:border-emerald-600 focus:outline-none">
                            <option value="mengajar">Present (Start Teaching Timer)</option>
                            <option value="izin">Leave / Duty</option>
                            <option value="digantikan">Substituted</option>
                            <option value="tidak_mengajar">Absent</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Select Instructor (Optional)</label>
                        <select name="user_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
                            <option value="">-- Select instructor or type manually below --</option>
                            @foreach($instructors as $inst)
                                <option value="{{ $inst->id }}">{{ $inst->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Instructor Name</label>
                            <input type="text" name="lecturer_name" placeholder="Full name & title" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Study Program</label>
                            <input type="text" name="study_program" value="Perhotelan" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Course / Practical Session *</label>
                        <input type="text" name="course_name" required placeholder="e.g. Front Office Lab" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Class / Shift</label>
                            <input type="text" name="class_group" placeholder="e.g. A / Morning" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 mb-1">Semester</label>
                            <input type="text" name="semester" placeholder="e.g. 3" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Notes / Remarks</label>
                        <input type="text" name="notes" placeholder="Topic notes or leave reason" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-emerald-600 focus:outline-none">
                    </div>

                    <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white text-xs font-extrabold shadow-sm transition">
                        &blacktriangleright; Submit Attendance / Check-In
                    </button>
                </form>
            </section>

            {{-- TODAY LOG --}}
            <section class="lg:col-span-7 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h2 class="text-sm font-extrabold text-slate-900">Today&apos;s Attendance Log</h2>
                        <p class="text-xs text-slate-500">{{ now()->format('d M Y') }} &bull; {{ $todayAttendances->count() }} records</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="border-b border-slate-200 text-[10px] uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="py-2 pr-3">Instructor</th>
                                <th class="py-2 pr-3">Course / Class</th>
                                <th class="py-2 pr-3">Status</th>
                                <th class="py-2 pr-3">Time</th>
                                <th class="py-2">Duration</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($todayAttendances as $att)
                                <tr>
                                    <td class="py-2.5 pr-3 font-bold text-slate-800">
                                        {{ $att->lecturer_name ?: ($att->user?->name ?? '-') }}
                                        <div class="text-[10px] font-normal text-slate-500">{{ $att->study_program }}</div>
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        <div class="font-semibold text-slate-700">{{ $att->course_name }}</div>
                                        @if($att->class_group || $att->semester)
                                            <div class="text-[10px] text-slate-500">
                                                @if($att->class_group) Class {{ $att->class_group }} @endif
                                                @if($att->semester) &bull; Sem {{ $att->semester }} @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-2.5 pr-3">
                                        @if($att->teaching_status === 'mengajar' && !$att->checked_out_at)
                                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-bold">Teaching</span>
                                        @elseif($att->teaching_status === 'mengajar')
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">Completed</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold capitalize">{{ str_replace('_', ' ', $att->teaching_status) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-2.5 pr-3 text-slate-600 font-mono text-[11px]">
                                        {{ $att->checked_in_at?->format('H:i') }} - {{ $att->checked_out_at?->format('H:i') ?? '...' }}
                                    </td>
                                    <td class="py-2.5 font-semibold text-slate-700">
                                        {{ $att->duration_minutes !== null ? $att->duration_minutes . ' mins' : 'Active' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-400">No attendance records today yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </main>

    <script>
        function updateClock() {
            const el = document.getElementById('live-clock');
            if (!el) return;
            const now = new Date();
            el.textContent = now.toLocaleTimeString('en-GB') + ' WIB';
        }
        updateClock();
        setInterval(updateClock, 1000);
    </script>
</body>
</html>