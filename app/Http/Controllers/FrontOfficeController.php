<?php

namespace App\Http\Controllers;

use App\Models\FolioItem;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FrontOfficeController extends Controller
{
    public function index(Request $request)
    {
        $rooms = Room::with(['roomType', 'activeReservation.guest'])
            ->orderBy('room_number')
            ->get();

        $vacantCleanRooms = Room::with('roomType')
            ->where('status', 'vacant_clean')
            ->orderBy('room_number')
            ->get();

        $reservations = Reservation::with(['guest', 'room.roomType', 'folioItems'])
            ->whereIn('status', ['reserved', 'checked_in'])
            ->latest()
            ->get();

        $guests = Guest::withCount('reservations')
            ->latest()
            ->get();

        // Filter Rentang Tanggal (Default: Hari Ini)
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
            'vacant_clean' => $rooms->where('status', 'vacant_clean')->count(),
            'vacant_dirty' => $rooms->where('status', 'vacant_dirty')->count(),
            'out_of_order' => $rooms->where('status', 'out_of_order')->count(),
        ];

        return view('front-office.index', compact(
            'rooms',
            'vacantCleanRooms',
            'reservations',
            'guests',
            'filteredPayments',
            'cashSummary',
            'stats',
            'startDate',
            'endDate'
        ));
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
            'rate_plan' => 'required|in:RO,RB,HB,FB',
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

            if (!empty($validated['preferences'])) {
                $guest->update(['preferences' => $validated['preferences']]);
            }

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
                'rate_plan' => $planCode,
                'ota_or_group_name' => $validated['ota_or_group_name'],
                'check_in_date' => $validated['check_in_date'],
                'check_out_date' => $validated['check_out_date'],
                'room_rate' => $rate,
                'meal_supplement' => $supplement,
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

        return back()->with('success', 'Reservasi / Check-In berhasil disimpan.');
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

        FolioItem::create([
            'reservation_id' => $reservation->id,
            'description' => $validated['description'],
            'type' => $validated['type'],
            'payment_method' => $validated['type'] === 'payment' ? ($validated['payment_method'] ?? 'cash') : null,
            'amount' => $validated['amount'],
        ]);

        return back()->with('success', 'Item folio berhasil ditambahkan.');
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
        if ($room->status === 'occupied') {
            return back()->withErrors(['room' => 'Kamar sedang Occupied. Lakukan Check-Out atau Room Move terlebih dahulu.']);
        }

        $validated = $request->validate([
            'status' => 'required|in:vacant_clean,vacant_dirty,out_of_order',
        ]);

        $room->update(['status' => $validated['status']]);

        if ($request->expectsJson()) { return response()->json(['ok' => true, 'status' => $validated['status']]); } if ($request->expectsJson()) { return response()->json(['ok' => true, 'status' => $validated['status']]); } return back()->with('success', "Status kamar {$room->room_number} diubah menjadi " . strtoupper(str_replace('_', ' ', $validated['status'])) . ".");
    }

    public function resetSandbox()
    {
        Artisan::call('migrate:fresh --seed');

        return back()->with('success', 'Mode Praktikum: Seluruh data simulasi sesi telah di-reset ke kondisi awal.');
    }
}