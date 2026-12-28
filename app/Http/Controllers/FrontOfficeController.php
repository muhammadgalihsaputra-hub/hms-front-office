<?php

namespace App\Http\Controllers;

use App\Models\ChargeIndicator;
use App\Models\FolioItem;
use App\Models\Guest;
use App\Models\LecturerAttendance;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FrontOfficeController extends Controller
{
        public function index(Request $request)
    {
        try {
            if (!Schema::hasTable('charge_indicators')) {
                Schema::create('charge_indicators', function ($t) {
                    $t->id();
                    $t->string('name');
                    $t->string('category', 50)->default('Fasilitas');
                    $t->decimal('default_amount', 12, 2)->default(0);
                    $t->string('description')->nullable();
                    $t->boolean('is_active')->default(true);
                    $t->timestamps();
                });
            }
                        if (Schema::hasTable('lecturer_attendances') && !Schema::hasColumn('lecturer_attendances', 'duration_minutes')) {
                Schema::table('lecturer_attendances', function ($t) {
                    $t->integer('duration_minutes')->nullable()->after('checked_out_at');
                });
            }
            if (Schema::hasTable('lecturer_attendances') && !Schema::hasColumn('lecturer_attendances', 'teaching_status')) {
                Schema::table('lecturer_attendances', function ($t) {
                    $t->string('teaching_status', 30)->default('mengajar')->after('semester');
                });
            }
            if (Schema::hasTable('lecturer_attendances') && !Schema::hasColumn('lecturer_attendances', 'lecturer_name')) {
                Schema::table('lecturer_attendances', function ($t) {
                    $t->string('lecturer_name')->nullable()->after('user_id');
                });
            }
        } catch (\Throwable $e) {
            // Abaikan jika sudah ada
        }
        $rooms = Room::with(['roomType', 'activeReservation.guest'])
            ->orderBy('room_number')
            ->get();

        $roomTypes = RoomType::withCount('rooms')
            ->orderBy('base_rate')
            ->get();

        $vacantCleanRooms = Room::with('roomType')
            ->whereIn('status', ['vci', 'vacant_clean'])
            ->orderBy('room_number')
            ->get();

        $reservations = Reservation::with(['guest', 'room.roomType', 'folioItems'])
            ->whereIn('status', ['reserved', 'checked_in'])
            ->latest()
            ->get();

        $recentCheckedOut = Reservation::with(['guest', 'room.roomType'])
            ->where('status', 'checked_out')
            ->whereDate('checked_out_at', today())
            ->latest('checked_out_at')
            ->get();

        $guests = Guest::withCount('reservations')
            ->latest()
            ->get();

        // Filter Rentang Tanggal Laporan Keuangan (Default: Hari Ini)
        $startDate = $request->input('start_date', today()->toDateString());
        $endDate = $request->input('end_date', today()->toDateString());

        $filteredPayments = FolioItem::with(['reservation.guest', 'reservation.room'])
            ->where('type', 'payment')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $filteredCharges = FolioItem::with(['reservation.guest', 'reservation.room'])
            ->where('type', 'charge')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->latest()
            ->get();

        $cashSummary = [
            'cash' => $filteredPayments->where('payment_method', 'cash')->sum('amount'),
            'qris' => $filteredPayments->where('payment_method', 'qris')->sum('amount'),
            'transfer' => $filteredPayments->where('payment_method', 'transfer')->sum('amount'),
            'debit' => $filteredPayments->where('payment_method', 'debit')->sum('amount'),
            'total' => $filteredPayments->sum('amount'),
            'total_charges' => $filteredCharges->sum('amount'),
        ];

        $stats = [
            'total_rooms' => $rooms->count(),
            'occupied' => $rooms->where('status', 'occupied')->count(),
            'vacant_clean' => $rooms->whereIn('status', ['vci', 'vacant_clean'])->count(),
            'vacant_dirty' => $rooms->whereIn('status', ['vdn', 'vdi', 'vacant_dirty'])->count(),
            'out_of_order' => $rooms->whereIn('status', ['oo', 'out_of_order'])->count(),
            'reserved_count' => $reservations->where('status', 'reserved')->count(),
            'inhouse_count' => $reservations->where('status', 'checked_in')->count(),
            'checked_out_today' => $recentCheckedOut->count(),
            'today_revenue' => FolioItem::where('type', 'payment')->whereDate('created_at', today())->sum('amount'),
            'outstanding_balance' => $reservations->where('status', 'checked_in')->sum(fn($r) => max(0, $r->balance)),
        ];

                // Data Presensi Mengajar Dosen + Filter Rentang Tanggal Maju/Mundur & Rekapitulasi
        $attStartDate = $request->input('att_start', today()->startOfMonth()->toDateString());
        $attEndDate = $request->input('att_end', today()->endOfMonth()->toDateString());
        if ($attEndDate < $attStartDate) {
            [$attStartDate, $attEndDate] = [$attEndDate, $attStartDate];
        }

        $activeAttendances = LecturerAttendance::with('user')
            ->whereNull('checked_out_at')
            ->where(function ($q) {
                $q->where('teaching_status', 'mengajar')->orWhereNull('teaching_status');
            })
            ->latest('checked_in_at')
            ->get();

        $attendanceHistory = LecturerAttendance::with('user')
            ->whereDate('checked_in_at', '>=', $attStartDate)
            ->whereDate('checked_in_at', '<=', $attEndDate)
            ->latest('checked_in_at')
            ->get();

        $attendanceRecap = [
            'total_records' => $attendanceHistory->count(),
            'mengajar_count' => $attendanceHistory->filter(fn($a) => ($a->teaching_status ?? 'mengajar') === 'mengajar')->count(),
            'tidak_mengajar_count' => $attendanceHistory->where('teaching_status', 'tidak_mengajar')->count(),
            'izin_count' => $attendanceHistory->whereIn('teaching_status', ['izin', 'digantikan'])->count(),
            'total_minutes' => $attendanceHistory->filter(fn($a) => ($a->teaching_status ?? 'mengajar') === 'mengajar')->sum(function ($a) {
                if (($a->duration_minutes ?? 0) > 0) return (int) $a->duration_minutes;
                if ($a->checked_in_at && $a->checked_out_at) return max(1, (int) $a->checked_in_at->diffInMinutes($a->checked_out_at));
                return 0;
            }),
        ];
        $attendanceRecap['attendance_rate'] = $attendanceRecap['total_records'] > 0
            ? round(($attendanceRecap['mengajar_count'] / $attendanceRecap['total_records']) * 100, 1)
            : 0;

        $users = User::whereIn('role', ['master', 'admin'])->orderBy('name')->get();
        $chargeIndicators = ChargeIndicator::orderBy('category')->orderBy('name')->get();

        $chargeIndicators = Schema::hasTable('charge_indicators')
            ? ChargeIndicator::orderBy('category')->orderBy('name')->get()
            : collect();
        view()->share('chargeIndicators', $chargeIndicators);

                $hkSummary = [
            "vacant_dirty" => \App\Models\Room::whereIn("status", ["vdn", "vdi", "vacant_dirty"])->count(),
            "occupied_dirty" => \App\Models\Room::whereIn("status", ["ocd", "occupied_dirty"])->count(),
            "out_of_order" => \App\Models\Room::whereIn("status", ["oo", "out_of_order"])->count(),
            "low_stocks" => class_exists(\App\Models\Housekeeping\HkItem::class)
                ? \App\Models\Housekeeping\HkItem::whereColumn("clean_stock", "<=", "min_stock")->count()
                : 0,
            "open_reports" => class_exists(\App\Models\Housekeeping\HkReport::class)
                ? \App\Models\Housekeeping\HkReport::where("status", "open")->count()
                : 0,
        ];
        return view('front-office.index', compact(
            'rooms',
            'roomTypes',
            'vacantCleanRooms',
            'reservations',
            'recentCheckedOut',
            'guests',
            'filteredPayments',
            'cashSummary',
            'stats',
            'startDate',
            'endDate',
            'activeAttendances',
            'attendanceHistory',
            'attStartDate',
            'attEndDate',
            'attendanceRecap',
            'users'
        , 'hkSummary'));
    }

    public function storeReservation(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'id_number' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:100',
            'preferences' => 'nullable|string',
            'room_id' => 'required|exists:rooms,id',
            'booking_source' => 'required|in:walk_in,individual,group,ota',
            'rate_plan' => 'required|in:RO,RB',
            'ota_or_group_name' => 'nullable|string|max:100',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after:check_in_date',
            'action_type' => 'required|in:reserve,checkin_now',
        ]);

        DB::transaction(function () use ($validated) {
            $room = Room::with('roomType')->findOrFail($validated['room_id']);

            $guest = Guest::firstOrCreate(
                [
                    'full_name' => $validated['full_name'],
                    'phone' => $validated['phone'],
                ],
                [
                    'id_number' => $validated['id_number'],
                    'email' => ($validated['email'] ?? null),
                    'preferences' => $validated['preferences'],
                ]
            );

            $guest->update(array_filter([
                'id_number' => $validated['id_number'] ?? $guest->id_number,
                'email' => $validated['email'] ?? $guest->email,
                'preferences' => $validated['preferences'] ?? $guest->preferences,
            ]));

            $isCheckInNow = $validated['action_type'] === 'checkin_now';
            $nights = max(
                1,
                Carbon::parse($validated['check_in_date'])->diffInDays(Carbon::parse($validated['check_out_date']))
            );
            $planCode = $validated['rate_plan'];
            $supplement = Reservation::RATE_PLANS[$planCode]['supplement'] ?? 0;
            $rate = $room->roomType->base_rate + $supplement;

            $reservation = Reservation::create([
                'booking_code' => 'HMS-' . strtoupper(Str::random(6)),
                'guest_id' => $guest->id,
                'room_id' => $room->id,
                'booking_source' => $validated['booking_source'],
                'rate_plan' => $planCode,
                'ota_or_group_name' => $validated['ota_or_group_name'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'room_rate' => $rate,
                'meal_supplement' => $supplement,
                'status' => $isCheckInNow ? 'checked_in' : 'reserved',
                'checked_in_at' => $isCheckInNow ? now() : null,
            ]);

            FolioItem::create([
                'reservation_id' => $reservation->id,
                'description' => "Room Charge [{$planCode}] ({$nights} malam @ Rp " . number_format($rate, 0, ',', '.') . ")",
                'type' => 'charge',
                'amount' => $nights * $rate,
            ]);

            if ($isCheckInNow) {
                $room->update(['status' => 'occupied']);
            }
        });

        return back()->with('success', $validated['action_type'] === 'checkin_now'
            ? 'Tamu berhasil langsung Check-In!'
            : 'Reservasi baru berhasil disimpan.');
    }

    public function checkIn(Reservation $reservation)
    {
        DB::transaction(function () use ($reservation) {
            $reservation->update([
                'status' => 'checked_in',
                'checked_in_at' => now(),
            ]);

            $reservation->room->update(['status' => 'occupied']);
        });

        return back()->with('success', "Tamu {$reservation->guest->full_name} berhasil Check-In ke kamar {$reservation->room->room_number}.");
    }

    public function roomMove(Request $request, Reservation $reservation)
    {
        $request->validate([
            'new_room_id' => ['required', 'exists:rooms,id', Rule::notIn([$reservation->room_id])],
        ], [
            'new_room_id.not_in' => 'Kamar tujuan tidak boleh sama dengan kamar saat ini.',
        ]);

        DB::transaction(function () use ($request, $reservation) {
            $oldRoom = $reservation->room;
            $newRoom = Room::findOrFail($request->new_room_id);

            if ($reservation->status === 'checked_in') {
                $oldRoom->update(['status' => 'vacant_dirty']);
                $newRoom->update(['status' => 'occupied']);
            }

            $reservation->update(['room_id' => $newRoom->id]);
        });

        return back()->with('success', 'Pindah kamar (Room Move) berhasil diproses.');
    }

    public function extendStay(Request $request, Reservation $reservation)
    {
        $request->validate([
            'new_check_out_date' => 'required|date|after:' . $reservation->check_out_date,
        ]);

        DB::transaction(function () use ($request, $reservation) {
            $oldDate = Carbon::parse($reservation->check_out_date);
            $newDate = Carbon::parse($request->new_check_out_date);
            $extraNights = max(1, $oldDate->diffInDays($newDate));
            $extraAmount = $extraNights * $reservation->room_rate;

            $reservation->update([
                'check_out_date' => $newDate->toDateString(),
            ]);

            FolioItem::create([
                'reservation_id' => $reservation->id,
                'description' => "Extend Stay (+{$extraNights} malam s/d {$newDate->format('d/m/Y')})",
                'type' => 'charge',
                'amount' => $extraAmount,
            ]);
        });

        return back()->with('success', 'Perpanjangan menginap (Extend Stay) & tagihan folio berhasil diperbarui.');
    }

    public function addFolioItem(Request $request, Reservation $reservation)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'type' => 'required|in:charge,payment',
            'payment_method' => 'nullable|in:cash,qris,transfer,debit',
            'amount' => 'required|numeric|min:1',
        ]);

        $amountToRecord = (float) $validated['amount'];
        $description = $validated['description'];
        $msg = 'Item charge folio berhasil ditambahkan.';

        if ($validated['type'] === 'payment') {
            $currentBalance = max(0, (float) $reservation->balance);
            $tendered = $amountToRecord;
            if ($currentBalance > 0 && $tendered > $currentBalance) {
                $change = $tendered - $currentBalance;
                $amountToRecord = $currentBalance;
                $description .= ' (Tunai Rp ' . number_format($tendered, 0, ',', '.') . ' | Kembalian Rp ' . number_format($change, 0, ',', '.') . ')';
                $msg = 'Pelunasan tercatat! Uang kembalian tamu: Rp ' . number_format($change, 0, ',', '.');
            } else {
                $sisa = max(0, $currentBalance - $tendered);
                $msg = $sisa == 0
                    ? 'Tagihan folio LUNAS (Rp 0) & tercatat di laporan keuangan!'
                    : 'Pembayaran termin Rp ' . number_format($tendered, 0, ',', '.') . ' tercatat! Sisa tagihan tamu: Rp ' . number_format($sisa, 0, ',', '.') . ' (Check-Out terkunci hingga sisa Rp 0)';
            }
        }

        FolioItem::create([
            'reservation_id' => $reservation->id,
            'description' => $description,
            'type' => $validated['type'],
            'payment_method' => $validated['type'] === 'payment' ? ($validated['payment_method'] ?? 'cash') : null,
            'amount' => $amountToRecord,
        ]);

        return back()->with('success', $msg);
    }

    public function checkout(Reservation $reservation)
    {
        if ($reservation->balance > 0) {
            return back()->withErrors([
                'checkout' => 'Check-out ditolak: Masih ada sisa tagihan Rp ' . number_format($reservation->balance, 0, ',', '.') . '. Harap lunasi di Folio terlebih dahulu.',
            ]);
        }

        DB::transaction(function () use ($reservation) {
            $reservation->update([
                'status' => 'checked_out',
                'checked_out_at' => now(),
            ]);

            if ($reservation->room) {
                $reservation->room->update([
                    'status' => 'vacant_dirty',
                ]);
            }
        });

        return back()->with('success', "Check-out selesai. Status kamar {$reservation->room->room_number} otomatis menjadi Vacant Dirty.");
    }

    public function updateRoomStatus(Request $request, Room $room)
    {
        /* FO_READONLY_ROOM_STATUS */
        return back()->withErrors(['room' => 'Status kebersihan kamar hanya dapat diubah melalui modul Housekeeping (HK).']);

        if ($room->status === 'occupied') {
            return back()->withErrors(['room' => 'Kamar sedang Occupied. Lakukan Check-Out atau Room Move terlebih dahulu.']);
        }

        $validated = $request->validate([
            'status' => 'required|in:vci,vcn,vdi,vdn,occ,ocd,oo,hu,vacant_clean,vacant_dirty,occupied_dirty,out_of_order',
        ]);

        $room->update(['status' => $validated['status']]);

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'status' => $validated['status']]);
        }

        return back()->with('success', "Status kamar {$room->room_number} diubah menjadi " . strtoupper(str_replace('_', ' ', $validated['status'])) . ".");
    }

        // ==================== PRESENSI MENGAJAR DOSEN ====================
    public function lecturerCheckIn(Request $request)
    {
        if (Schema::hasTable('lecturer_attendances')) {
            Schema::table('lecturer_attendances', function ($t) {
                if (!Schema::hasColumn('lecturer_attendances', 'lecturer_name')) {
                    $t->string('lecturer_name')->nullable()->after('user_id');
                }
                if (!Schema::hasColumn('lecturer_attendances', 'study_program')) {
                    $t->string('study_program', 100)->nullable()->after('lecturer_name');
                }
                if (!Schema::hasColumn('lecturer_attendances', 'semester')) {
                    $t->string('semester', 30)->nullable()->after('class_group');
                }
                if (!Schema::hasColumn('lecturer_attendances', 'teaching_status')) {
                    $t->string('teaching_status', 30)->default('mengajar')->after('semester');
                }
                if (!Schema::hasColumn('lecturer_attendances', 'duration_minutes')) {
                    $t->integer('duration_minutes')->nullable()->after('checked_out_at');
                }
            });
        }

        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'lecturer_name' => 'nullable|string|max:120',
            'study_program' => 'nullable|string|max:100',
            'course_name' => 'required|string|max:120',
            'class_group' => 'nullable|string|max:60',
            'semester' => 'nullable|string|max:30',
            'teaching_status' => 'nullable|in:mengajar,tidak_mengajar,izin,digantikan',
            'submit_mode' => 'nullable|in:checkin,completed',
            'teaching_date' => 'nullable|date',
            'check_in_time' => 'nullable|string|max:10',
            'check_out_time' => 'nullable|string|max:10',
            'duration_hours' => 'nullable|integer|min:0|max:24',
            'duration_minutes' => 'nullable|integer|min:0|max:1440',
            'notes' => 'nullable|string|max:255',
        ]);

        $selectedUser = !empty($validated['user_id']) ? User::find($validated['user_id']) : null;
        $lecturerName = trim((string) ($validated['lecturer_name'] ?? ''));
        if ($lecturerName === '' && $selectedUser) {
            $lecturerName = $selectedUser->name;
        }
        if ($lecturerName === '') {
            return redirect('/?tab=lecturer-attendance')
                ->withErrors(['lecturer_name' => 'Silakan pilih pengajar atau ketik nama pengajar terlebih dahulu.']);
        }

        $teachingStatus = $validated['teaching_status'] ?? 'mengajar';
        $submitMode = $validated['submit_mode'] ?? 'checkin';

        $dateStr = !empty($validated['teaching_date']) ? $validated['teaching_date'] : Carbon::today()->format('Y-m-d');
        $inTimeStr = !empty($validated['check_in_time']) ? $validated['check_in_time'] : now()->format('H:i');
        $checkedInAt = Carbon::parse($dateStr . ' ' . $inTimeStr);

        $hours = (int) ($validated['duration_hours'] ?? 0);
        $mins = (int) ($validated['duration_minutes'] ?? 0);
        $totalMinutes = ($hours * 60) + $mins;

        $checkedOutAt = null;

        // Jika status bukan hadir mengajar (Tidak Mengajar / Izin / Digantikan) atau mode Simpan Selesai
        if ($teachingStatus !== 'mengajar') {
            $checkedOutAt = $checkedInAt->copy();
            $totalMinutes = 0;
        } elseif ($submitMode === 'completed') {
            if (!empty($validated['check_out_time'])) {
                $checkedOutAt = Carbon::parse($dateStr . ' ' . $validated['check_out_time']);
                if ($checkedOutAt->lessThan($checkedInAt)) {
                    $checkedOutAt->addDay();
                }
                if ($totalMinutes <= 0) {
                    $totalMinutes = max(1, (int) $checkedInAt->diffInMinutes($checkedOutAt));
                }
            } elseif ($totalMinutes > 0) {
                $checkedOutAt = $checkedInAt->copy()->addMinutes($totalMinutes);
            } else {
                $checkedOutAt = now();
                $totalMinutes = max(1, (int) $checkedInAt->diffInMinutes($checkedOutAt));
            }
        }

        LecturerAttendance::create([
            'user_id' => $selectedUser?->id ?? Auth::id(),
            'lecturer_name' => $lecturerName,
            'study_program' => $validated['study_program'] ?? null,
            'course_name' => $validated['course_name'],
            'class_group' => $validated['class_group'] ?? null,
            'semester' => $validated['semester'] ?? null,
            'teaching_status' => $teachingStatus,
            'checked_in_at' => $checkedInAt,
            'checked_out_at' => $checkedOutAt,
            'duration_minutes' => $totalMinutes > 0 ? $totalMinutes : null,
            'notes' => $validated['notes'] ?? null,
        ]);

        $msg = $checkedOutAt === null
            ? "Check-In mengajar berhasil untuk {$lecturerName} ({$validated['course_name']}). Sesi sedang berlangsung!"
            : "Data presensi & rekap mengajar {$lecturerName} ({$validated['course_name']}) berhasil disimpan!";

        return redirect('/?tab=lecturer-attendance')->with('success', $msg);
    }

    public function lecturerCheckOut(Request $request, $attendance)
    {
        $attendance = $attendance instanceof LecturerAttendance ? $attendance : LecturerAttendance::withoutGlobalScopes()->findOrFail($attendance);
        if ($attendance->checked_out_at) {
            return redirect('/?tab=lecturer-attendance')
                ->with('success', 'Sesi mengajar ini sudah di-Check-Out sebelumnya.');
        }

        $validated = $request->validate([
            'check_out_time' => 'nullable|string|max:10',
            'duration_minutes' => 'nullable|integer|min:1|max:1440',
            'notes' => 'nullable|string|max:255',
        ]);

        $outAt = now();
        if (!empty($validated['check_out_time']) && $attendance->checked_in_at) {
            $outAt = Carbon::parse($attendance->checked_in_at->format('Y-m-d') . ' ' . $validated['check_out_time']);
            if ($outAt->lessThan($attendance->checked_in_at)) {
                $outAt->addDay();
            }
        }

        $mins = !empty($validated['duration_minutes'])
            ? (int) $validated['duration_minutes']
            : ($attendance->checked_in_at ? max(1, (int) $attendance->checked_in_at->diffInMinutes($outAt)) : ($attendance->duration_minutes ?? 60));

        $attendance->update([
            'checked_out_at' => $outAt,
            'duration_minutes' => $mins,
            'notes' => !empty($validated['notes']) ? $validated['notes'] : $attendance->notes,
        ]);

        return redirect('/?tab=lecturer-attendance')
            ->with('success', "Check-Out selesai untuk {$attendance->displayName()} (Durasi: {$attendance->fresh()->formatted_duration}).");
    }

    // ==================== CRUD DINAMIS ROOM TYPE & ROOM ====================
    public function storeRoomType(Request $request)
    {
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah data kamar.'); }
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Data khusus Admin / Master.'); }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:room_types,name',
            'base_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        RoomType::create($validated);

        return back()->with('success', "Tipe kamar {$validated['name']} berhasil ditambahkan.");
    }

    public function updateRoomType(Request $request, RoomType $roomType)
    {
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah data kamar.'); }
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Data khusus Admin / Master.'); }

        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:room_types,name,' . $roomType->id,
            'base_rate' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        $roomType->update($validated);

        return back()->with('success', "Tipe kamar {$roomType->name} berhasil diperbarui.");
    }

    public function destroyRoomType(RoomType $roomType)
    {
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah data kamar.'); }
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Data khusus Admin / Master.'); }

        if ($roomType->rooms()->count() > 0) {
            return back()->withErrors(['room_type' => 'Tipe kamar tidak dapat dihapus karena masih digunakan oleh kamar aktif.']);
        }

        $roomType->delete();

        return back()->with('success', 'Tipe kamar berhasil dihapus.');
    }

    public function storeRoom(Request $request)
    {
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah data kamar.'); }
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Data khusus Admin / Master.'); }

        $validated = $request->validate([
            'room_number' => 'required|string|max:20|unique:rooms,room_number',
            'floor' => 'required|integer|min:1|max:99',
            'room_type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:vci,vcn,vdi,vdn,occ,ocd,oo,hu,vacant_clean,vacant_dirty,occupied_dirty,out_of_order',
        ]);

        Room::create($validated);

        return back()->with('success', "Kamar {$validated['room_number']} berhasil ditambahkan.");
    }

    public function updateRoom(Request $request, Room $room)
    {
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah data kamar.'); }
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Data khusus Admin / Master.'); }

        $validated = $request->validate([
            'room_number' => 'required|string|max:20|unique:rooms,room_number,' . $room->id,
            'floor' => 'required|integer|min:1|max:99',
            'room_type_id' => 'required|exists:room_types,id',
            'status' => 'required|in:vci,vcn,vdi,vdn,occ,ocd,oo,hu,vacant_clean,vacant_dirty,occupied_dirty,out_of_order,occupied',
        ]);

        $room->update($validated);

        return back()->with('success', "Data kamar {$room->room_number} berhasil diperbarui.");
    }

    public function destroyRoom(Room $room)
    {
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah data kamar.'); }
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Data khusus Admin / Master.'); }

        if ($room->status === 'occupied' || $room->reservations()->whereIn('status', ['reserved', 'checked_in'])->exists()) {
            return back()->withErrors(['room' => 'Kamar tidak dapat dihapus karena sedang digunakan atau memiliki reservasi aktif.']);
        }

        $room->delete();

        return back()->with('success', 'Kamar berhasil dihapus.');
    }

    // ==================== HALAMAN KHUSUS PEMBAYARAN & MULTIPLE SETTLEMENT ====================
    public function paymentsPage(Request $request)
    {
        $selectedId = $request->input('reservation_id');

        $activeReservations = Reservation::with(['guest', 'room.roomType', 'folioItems'])
            ->whereIn('status', ['reserved', 'checked_in'])
            ->latest()
            ->get();

        $selectedReservation = $selectedId
            ? $activeReservations->firstWhere('id', (int) $selectedId)
            : $activeReservations->first();

        $chargeIndicators = ChargeIndicator::where('is_active', true)
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        $recentPayments = FolioItem::with(['reservation.guest', 'reservation.room'])
            ->where('type', 'payment')
            ->latest()
            ->take(15)
            ->get();

        return view('front-office.payments', compact(
            'activeReservations',
            'selectedReservation',
            'chargeIndicators',
            'recentPayments'
        ));
    }

    // ==================== CRUD INDIKATOR CHARGE ====================
    public function storeChargeIndicator(Request $request)
    {
       
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah master indikator charge.'); }
 return back()->with('error', 'Master Indikator Charge dinonaktifkan. Charge diinput manual langsung oleh FO pada Folio/Pembayaran.');
        /* GUARD_storeChargeIndicator */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Indikator Charge hanya untuk Admin / Master.'); }

        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:charge_indicators,name',
            'category' => 'required|string|max:50',
            'default_amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
        ]);

        ChargeIndicator::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'default_amount' => $validated['default_amount'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', "Indikator charge '{$validated['name']}' berhasil ditambahkan.");
    }

    public function updateChargeIndicator(Request $request, ChargeIndicator $chargeIndicator)
    {
       
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah master indikator charge.'); }
 return back()->with('error', 'Master Indikator Charge dinonaktifkan. Charge diinput manual langsung oleh FO pada Folio/Pembayaran.');
        /* GUARD_updateChargeIndicator */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Indikator Charge hanya untuk Admin / Master.'); }

        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:charge_indicators,name,' . $chargeIndicator->id,
            'category' => 'required|string|max:50',
            'default_amount' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:255',
            'is_active' => 'nullable|boolean',
        ]);

        $chargeIndicator->update([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'default_amount' => $validated['default_amount'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Indikator charge '{$chargeIndicator->name}' berhasil diperbarui.");
    }

    public function destroyChargeIndicator(ChargeIndicator $chargeIndicator)
    {
       
        if (!auth()->user()->isMaster()) { return back()->with('error', 'Akses dikunci: Hanya Master (Developer) yang dapat mengubah master indikator charge.'); }
 return back()->with('error', 'Master Indikator Charge dinonaktifkan. Charge diinput manual langsung oleh FO pada Folio/Pembayaran.');
        /* GUARD_destroyChargeIndicator */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses Master Indikator Charge hanya untuk Admin / Master.'); }

        $chargeIndicator->delete();
        return back()->with('success', 'Indikator charge berhasil dihapus.');
    }

    private function authorizeAdminOrMaster(): void
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin', 'master'], true)) {
            abort(403, 'Akses ditolak: Pengaturan Master Indikator Charge hanya dapat diakses oleh Admin (Staff) dan Master (Dosen/Petinggi).');
        }
    }

    public function chargeIndicatorsPage()
    {
       
        if (!auth()->user()->isMaster()) { return redirect()->route('fo.index')->with('info', 'Indikator charge diinput manual oleh FO pada menu Folio/Pembayaran.'); }
 if (!auth()->user()->isMaster()) { return redirect()->route('fo.index')->with('info', 'Indikator charge diinput manual oleh FO pada menu Folio/Pembayaran.'); }
        $chargeIndicators = Schema::hasTable('charge_indicators')
            ? ChargeIndicator::orderBy('category')->orderBy('name')->get()
            : collect();
        return view('front-office.charge-indicators', compact('chargeIndicators'));
    }

        public function resetSandbox(Request $request)
    {
        /* ADMIN_MASTER_GUARD_RESET */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) {
            abort(403, 'Akses ditolak: Hanya Dosen/Admin atau Master yang dapat menghapus data praktikum.');
        }
        if (session('app_mode', 'professional') !== 'practice') {
            return back()->withErrors(['sandbox' => 'Mode Profesional sedang aktif! Reset data dummy hanya diizinkan pada Mode Praktikum agar data utama tetap aman.']);
        }
        DB::table('folio_items')->delete();
        DB::table('reservations')->delete();
        DB::table('guests')->delete();
        DB::table('rooms')->update(['status' => 'vci']);

        return back()->with('success', 'Mode Praktikum: Data transaksi dibersihkan ke Rp 0 tanpa menghapus user & master kamar.');
    }

        public function lecturerReopen(LecturerAttendance $attendance)
    {
        /* GUARD_lecturerReopen */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses ditolak: Hanya Admin atau Master yang dapat mengelola arsip presensi dosen.'); }

        return redirect('/?tab=lecturer-attendance')
            ->withErrors(['attendance' => 'Sesi mengajar yang sudah di-Check-Out bersifat final dan tidak dapat dibuka kembali.']);
    }

        public function lecturerDestroy($attendance)
    {
        /* GUARD_lecturerDestroy */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses ditolak: Hanya Admin atau Master yang dapat mengelola arsip presensi dosen.'); }

        $record = $attendance instanceof LecturerAttendance
            ? $attendance
            : LecturerAttendance::withoutGlobalScopes()->find($attendance);

        if (!$record) {
            return redirect('/?tab=lecturer-attendance')
                ->with('success', 'Catatan presensi sudah terhapus sebelumnya.');
        }

        $name = $record->displayName();
        $record->delete();

        return redirect('/?tab=lecturer-attendance')
            ->with('success', "Catatan presensi {$name} berhasil dihapus.");
    }
}
