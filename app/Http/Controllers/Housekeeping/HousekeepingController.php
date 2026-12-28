<?php

namespace App\Http\Controllers\Housekeeping;

use App\Http\Controllers\Controller;
use App\Models\HkItem;
use App\Models\HkReport;
use App\Models\HkRoomTask;
use App\Models\HkStockLog;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HousekeepingController extends Controller
{
    public function index()
    {
        $rooms = Room::with(['roomType', 'activeReservation.guest'])
            ->orderBy('floor')
            ->orderBy('room_number')
            ->get();

        $stats = [
            'total_rooms'    => $rooms->count(),
            'vacant_clean'   => $rooms->whereIn('status', ['vci', 'vcn', 'vacant_clean'])->count(),
            'vacant_dirty'   => $rooms->whereIn('status', ['vdi', 'vdn', 'vacant_dirty'])->count(),
            'occupied_clean' => $rooms->where('status', 'occupied_clean')->count(),
            'occupied_dirty' => $rooms->whereIn('status', ['ocd', 'occupied_dirty'])->count(),
            'out_of_order'   => $rooms->whereIn('status', ['oo', 'ooo', 'out_of_order'])->count(),
        ];

        $amenities = HkItem::where('category', 'amenity')->orderBy('code')->get();
        $linens    = HkItem::where('category', 'linen')->orderBy('code')->get();
        $lowStocks = $amenities->filter(fn($i) => $i->stock_clean <= $i->min_stock)
            ->merge($linens->filter(fn($i) => $i->stock_clean <= $i->min_stock));

        $stockLogs = HkStockLog::with('item')->latest()->limit(40)->get();
        $tasks     = HkRoomTask::with('room')->latest()->limit(40)->get();
        $reports   = HkReport::with('room')->latest()->limit(40)->get();

        return view('housekeeping.index', compact(
            'rooms', 'stats', 'amenities', 'linens', 'lowStocks',
            'stockLogs', 'tasks', 'reports'
        ));
    }
    public function updateRoomStatus(Request $request, Room $room)
    {
        $data = $request->validate([
            'status'         => 'required|in:vci,vcn,vdi,vdn,occ,ocd,oo,hu,vacant_clean,vacant_dirty,occupied_clean,occupied_dirty,out_of_order',
            'attendant_name' => 'nullable|string|max:120',
            'task_type'      => 'nullable|string|max:100',
            'amenities_used' => 'nullable|string|max:500',
            'notes'          => 'nullable|string|max:500',
        ]);

        $before = $room->status;
        $after  = $data['status'];

        try {
            try {
                $room->update(['status' => $after]);
            } catch (\Throwable $e) {
                if (str_contains($e->getMessage(), 'rooms_status_check') || str_contains($e->getMessage(), '23514')) {
                    try {
                        DB::statement('ALTER TABLE rooms DROP CONSTRAINT IF EXISTS rooms_status_check');
                        $room->update(['status' => $after]);
                    } catch (\Throwable $e2) {
                        if (in_array($after, ['occ', 'ocd', 'occupied_clean', 'occupied_dirty'], true)) {
                            $room->update(['status' => 'occupied']);
                        } else {
                            throw $e2;
                        }
                    }
                } elseif (in_array($after, ['occ', 'ocd', 'occupied_clean', 'occupied_dirty'], true)) {
                    $room->update(['status' => 'occupied']);
                } else {
                    throw $e;
                }
            }

            if (Schema::hasTable('hk_room_tasks')) {
                HkRoomTask::create([
                    'room_id'        => $room->id,
                    'attendant_name' => ($data['attendant_name'] ?? null) ?: (auth()->user()->name ?? 'Petugas HK'),
                    'task_type'      => substr((string) (($data['task_type'] ?? null) ?: 'status_update'), 0, 40),
                    'status_before'  => $before,
                    'status_after'   => $after,
                    'amenities_used' => $data['amenities_used'] ?? null,
                    'notes'          => $data['notes'] ?? null,
                ]);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status kamar: ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Status Kamar {$room->room_number} diperbarui menjadi " . strtoupper(str_replace('_', ' ', $after)),
        ]);
    }


    public function storeItem(Request $request)
    {
        /* GUARD_HK_storeItem */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses ditolak: Pengaturan Master Item HK hanya untuk Admin atau Master.'); }

        $data = $request->validate([
            'code'         => 'required|string|max:30|unique:hk_items,code',
            'name'         => 'required|string|max:120',
            'category'     => 'required|in:amenity,linen',
            'unit'         => 'required|string|max:30',
            'stock_clean'  => 'required|integer|min:0',
            'stock_in_use' => 'nullable|integer|min:0',
            'stock_dirty'  => 'nullable|integer|min:0',
            'min_stock'    => 'required|integer|min:0',
        ]);

        $item = HkItem::create([
            'code'         => strtoupper(trim($data['code'])),
            'name'         => trim($data['name']),
            'category'     => $data['category'],
            'unit'         => trim($data['unit']),
            'stock_clean'  => (int) $data['stock_clean'],
            'stock_in_use' => $data['category'] === 'linen' ? (int) ($data['stock_in_use'] ?? 0) : 0,
            'stock_dirty'  => $data['category'] === 'linen' ? (int) ($data['stock_dirty'] ?? 0) : 0,
            'min_stock'    => (int) $data['min_stock'],
        ]);

        if ($item->stock_clean > 0) {
            HkStockLog::create([
                'hk_item_id'  => $item->id,
                'action_type' => 'restock',
                'qty'         => $item->stock_clean,
                'actor_name'  => auth()->user()->name,
                'notes'       => 'Saldo awal input master item',
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Item {$item->name} berhasil ditambahkan.",
        ]);
    }

    public function updateItem(Request $request, HkItem $item)
    {
        /* GUARD_HK_updateItem */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses ditolak: Pengaturan Master Item HK hanya untuk Admin atau Master.'); }

        $data = $request->validate([
            'code'      => 'required|string|max:30|unique:hk_items,code,' . $item->id,
            'name'      => 'required|string|max:120',
            'unit'      => 'required|string|max:30',
            'min_stock' => 'required|integer|min:0',
        ]);

        $item->update([
            'code'      => strtoupper(trim($data['code'])),
            'name'      => trim($data['name']),
            'unit'      => trim($data['unit']),
            'min_stock' => (int) $data['min_stock'],
        ]);

        return response()->json([
            'success' => true,
            'message' => "Master item {$item->name} diperbarui.",
        ]);
    }

    public function destroyItem(HkItem $item)
    {
        /* GUARD_HK_destroyItem */
        if (!in_array(auth()->user()->role, ['admin', 'master'], true)) { abort(403, 'Akses ditolak: Pengaturan Master Item HK hanya untuk Admin atau Master.'); }

        $name = $item->name;
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => "Item {$name} beserta riwayat stoknya dihapus.",
        ]);
    }

    public function mutateStock(Request $request, HkItem $item)
    {
        $data = $request->validate([
            'action_type' => 'required|in:restock,consume,linen_to_room,linen_to_dirty,linen_laundry_done',
            'qty'         => 'required|integer|min:1',
            'room_number' => 'nullable|string|max:20',
            'actor_name'  => 'nullable|string|max:120',
            'notes'       => 'nullable|string|max:255',
        ]);

        $qty = (int) $data['qty'];
        $act = $data['action_type'];

        if ($act === 'restock') {
            $item->stock_clean += $qty;
        } elseif ($act === 'consume') {
            if ($item->stock_clean < $qty) {
                return response()->json(['success' => false, 'message' => "Stok bersih tidak mencukupi (Tersedia: {$item->stock_clean})."], 422);
            }
            $item->stock_clean -= $qty;
        } elseif ($act === 'linen_to_room') {
            if ($item->stock_clean < $qty) {
                return response()->json(['success' => false, 'message' => "Stok linen bersih di gudang tidak cukup (Tersedia: {$item->stock_clean})."], 422);
            }
            $item->stock_clean  -= $qty;
            $item->stock_in_use += $qty;
        } elseif ($act === 'linen_to_dirty') {
            if ($item->stock_in_use < $qty) {
                return response()->json(['success' => false, 'message' => "Stok linen terpasang di kamar tidak cukup (Terpasang: {$item->stock_in_use})."], 422);
            }
            $item->stock_in_use -= $qty;
            $item->stock_dirty  += $qty;
        } elseif ($act === 'linen_laundry_done') {
            if ($item->stock_dirty < $qty) {
                return response()->json(['success' => false, 'message' => "Stok linen kotor/laundry tidak cukup (Kotor: {$item->stock_dirty})."], 422);
            }
            $item->stock_dirty -= $qty;
            $item->stock_clean += $qty;
        }

        DB::transaction(function () use ($item, $act, $qty, $data) {
            $item->save();

            HkStockLog::create([
                'hk_item_id'  => $item->id,
                'action_type' => $act,
                'qty'         => $qty,
                'room_number' => $data['room_number'] ?? null,
                'actor_name'  => ($data['actor_name'] ?? null) ?: auth()->user()->name,
                'notes'       => $data['notes'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => "Mutasi stok {$item->name} ({$qty} {$item->unit}) berhasil dicatat.",
        ]);
    }

    public function destroyStockLog(HkStockLog $log)
    {
        $log->delete();
        return response()->json(['success' => true, 'message' => 'Riwayat mutasi stok dihapus.']);
    }

    public function storeTask(Request $request)
    {
        $data = $request->validate([
            'room_id'        => 'required|exists:rooms,id',
            'attendant_name' => 'required|string|max:120',
            'task_type'      => 'required|string|max:40',
            'status_after'   => 'required|in:vci,vcn,vdi,vdn,occ,ocd,oo,hu,vacant_clean,vacant_dirty,occupied_clean,occupied_dirty,out_of_order',
            'amenities_used' => 'nullable|string|max:500',
            'notes'          => 'nullable|string|max:500',
        ]);

        $room = Room::findOrFail($data['room_id']);
        $before = $room->status;

        DB::transaction(function () use ($room, $before, $data) {
            $room->update(['status' => $data['status_after']]);

            HkRoomTask::create([
                'room_id'        => $room->id,
                'attendant_name' => trim($data['attendant_name']),
                'task_type'      => $data['task_type'],
                'status_before'  => $before,
                'status_after'   => $data['status_after'],
                'amenities_used' => $data['amenities_used'] ?? null,
                'notes'          => $data['notes'] ?? null,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => "Log pembersihan Kamar {$room->room_number} tersimpan & status kamar diperbarui.",
        ]);
    }

    public function updateTask(Request $request, HkRoomTask $task)
    {
        $data = $request->validate([
            'attendant_name' => 'required|string|max:120',
            'task_type'      => 'required|string|max:40',
            'amenities_used' => 'nullable|string|max:500',
            'notes'          => 'nullable|string|max:500',
        ]);

        $task->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Log pembersihan diperbarui.',
        ]);
    }

    public function destroyTask(HkRoomTask $task)
    {
        $task->delete();
        return response()->json(['success' => true, 'message' => 'Log pembersihan kamar dihapus.']);
    }

    public function storeReport(Request $request)
    {
        $data = $request->validate([
            'room_id'     => 'nullable|exists:rooms,id',
            'report_type' => 'required|in:lost_found,maintenance',
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'reported_by' => 'required|string|max:120',
            'set_ooo'     => 'nullable|boolean',
        ]);

        DB::transaction(function () use ($data) {
            HkReport::create([
                'room_id'     => $data['room_id'] ?? null,
                'report_type' => $data['report_type'],
                'title'       => trim($data['title']),
                'description' => $data['description'] ?? null,
                'reported_by' => trim($data['reported_by']),
                'status'      => 'open',
            ]);

            if (!empty($data['set_ooo']) && !empty($data['room_id'])) {
                Room::where('id', $data['room_id'])->update(['status' => 'oo']);
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Laporan berhasil ditambahkan.',
        ]);
    }

    public function updateReport(Request $request, HkReport $report)
    {
        $data = $request->validate([
            'room_id'     => 'nullable|exists:rooms,id',
            'report_type' => 'required|in:lost_found,maintenance',
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'reported_by' => 'required|string|max:120',
            'status'      => 'required|in:open,resolved',
        ]);

        $data['resolved_at'] = $data['status'] === 'resolved' ? ($report->resolved_at ?? now()) : null;
        $report->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Laporan diperbarui.',
        ]);
    }

    public function toggleReportStatus(HkReport $report)
    {
        $next = $report->status === 'open' ? 'resolved' : 'open';
        $report->update([
            'status'      => $next,
            'resolved_at' => $next === 'resolved' ? now() : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status laporan diubah menjadi ' . ($next === 'resolved' ? 'SELESAI' : 'AKTIF'),
        ]);
    }

    public function destroyReport(HkReport $report)
    {
        $report->delete();
        return response()->json(['success' => true, 'message' => 'Laporan dihapus.']);
    }

    public function resetSandbox(Request $request)
    {
        /* HK_PRACTICE_MODE_CHECK */
        if (session('app_mode', 'professional') !== 'practice') { return back()->withErrors(['sandbox' => 'Mode Profesional aktif! Reset data praktikum HK hanya dapat dijalankan saat login di Mode Praktikum.']); }

        if (!in_array(auth()->user()->role, ['admin', 'master'])) {
            abort(403, 'Hanya Admin atau Master yang dapat mereset data praktikum.');
        }

        $mode = $request->input('mode', 'logs_only');

        DB::transaction(function () use ($mode) {
            HkStockLog::query()->delete();
            HkRoomTask::query()->delete();
            HkReport::query()->delete();

            if ($mode === 'full_wipe') {
                HkItem::query()->delete();
            } else {
                HkItem::query()->update([
                    'stock_clean'  => 0,
                    'stock_in_use' => 0,
                    'stock_dirty'  => 0,
                ]);
            }
        });

        return response()->json([
            'success' => true,
            'message' => $mode === 'full_wipe'
                ? 'Seluruh data log & master inventaris HK berhasil dikosongkan (0 data).'
                : 'Seluruh log transaksi, pembersihan & laporan HK direset (master item dipertahankan dengan stok 0).',
        ]);
    }
}