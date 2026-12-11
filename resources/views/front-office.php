<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Front Office — HMS Lab Perhotelan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div class="max-w-7xl mx-auto p-4 md:p-6 space-y-6">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-5 rounded-xl shadow-sm border border-slate-200">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">Front Office & Reservation</h1>
                <p class="text-sm text-slate-500">HMS Lab Perhotelan — Room Rack, Reservasi, Guest Folio & Cash Report</p>
            </div>
            <form action="{{ route('fo.sandbox.reset') }}" method="POST" onsubmit="return confirm('Reset semua data praktikum ke awal?')">
                @csrf
                <button type="submit" class="px-4 py-2 text-sm font-medium bg-amber-100 text-amber-900 hover:bg-amber-200 rounded-lg border border-amber-300">
                    Reset Mode Praktikum
                </button>
            </form>
        </div>

        {{-- Notifikasi --}}
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Ringkasan Status Kamar --}}
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200">
                <div class="text-xs text-slate-500">Total Kamar</div>
                <div class="text-2xl font-bold mt-1">{{ $stats['total_rooms'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-emerald-200">
                <div class="text-xs text-emerald-700">Vacant Clean</div>
                <div class="text-2xl font-bold text-emerald-700 mt-1">{{ $stats['vacant_clean'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-rose-200">
                <div class="text-xs text-rose-700">Occupied</div>
                <div class="text-2xl font-bold text-rose-700 mt-1">{{ $stats['occupied'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-amber-200">
                <div class="text-xs text-amber-700">Vacant Dirty</div>
                <div class="text-2xl font-bold text-amber-700 mt-1">{{ $stats['vacant_dirty'] }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-300">
                <div class="text-xs text-slate-600">Out of Order</div>
                <div class="text-2xl font-bold text-slate-700 mt-1">{{ $stats['out_of_order'] }}</div>
            </div>
        </div>

        {{-- Visual Room Rack --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 space-y-4">
            <h2 class="text-lg font-semibold">Visual Room Rack</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3">
                @foreach($rooms as $room)
                    @php
                        $badgeColor = match($room->status) {
                            'vacant_clean' => 'bg-emerald-50 border-emerald-300 text-emerald-900',
                            'occupied' => 'bg-rose-50 border-rose-300 text-rose-900',
                            'vacant_dirty' => 'bg-amber-50 border-amber-300 text-amber-900',
                            default => 'bg-slate-100 border-slate-300 text-slate-700',
                        };
                    @endphp
                    <div class="p-3.5 rounded-xl border {{ $badgeColor }} flex flex-col justify-between space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-bold">{{ $room->room_number }}</span>
                            <span class="text-[11px] font-semibold uppercase px-2 py-0.5 rounded bg-white/70">
                                {{ str_replace('_', ' ', $room->status) }}
                            </span>
                        </div>
                        <div class="text-xs opacity-80">
                            {{ $room->roomType->name }} • Rp {{ number_format($room->roomType->base_rate, 0, ',', '.') }}
                        </div>
                        @if($room->activeReservation)
                            <div class="text-xs font-medium pt-1 border-t border-black/10 truncate">
                                Tamu: {{ $room->activeReservation->guest->full_name }}
                            </div>
                        @else
                            <div class="text-xs opacity-60 pt-1 border-t border-black/10">
                                Tidak ada tamu aktif
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Form Reservasi / Walk-In / Check-In --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 space-y-4">
            <h2 class="text-lg font-semibold">Buat Reservasi / Walk-In / Check-In</h2>
            <form action="{{ route('fo.reservations.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium mb-1">Nama Lengkap Tamu *</label>
                    <input type="text" name="full_name" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">No. Identitas (KTP/Paspor)</label>
                    <input type="text" name="id_number" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">No. Telepon</label>
                    <input type="text" name="phone" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Tipe Pemesanan</label>
                    <select name="booking_source" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                        <option value="walk_in">Walk-In</option>
                        <option value="individual">Individual</option>
                        <option value="group">Group</option>
                        <option value="ota">Simulasi OTA / Travel Agent</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Nama OTA / Group (Opsional)</label>
                    <input type="text" name="ota_or_group_name" placeholder="Contoh: Traveloka / Rombongan Diklat" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Pilih Kamar (Vacant Clean) *</label>
                    <select name="room_id" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                        @foreach($vacantCleanRooms as $room)
                            <option value="{{ $room->id }}">
                                {{ $room->room_number }} — {{ $room->roomType->name }} (Rp {{ number_format($room->roomType->base_rate, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Tanggal Check-In *</label>
                    <input type="date" name="check_in_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium mb-1">Tanggal Check-Out *</label>
                    <input type="date" name="check_out_date" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium mb-1">Catatan Tamu (CRM)</label>
                    <input type="text" name="preferences" placeholder="Contoh: Lantai rendah, extra pillow" class="w-full rounded-lg border-slate-300 border px-3 py-2 text-sm">
                </div>
                <div class="md:col-span-2 flex items-end gap-3">
                    <button type="submit" name="action_type" value="reserve" class="px-4 py-2 rounded-lg bg-slate-800 text-white text-sm font-medium hover:bg-slate-900">
                        Simpan Reservasi
                    </button>
                    <button type="submit" name="action_type" value="checkin_now" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-medium hover:bg-blue-700">
                        Check-In Langsung
                    </button>
                </div>
            </form>
        </div>

        {{-- Daftar Reservasi Aktif & Guest Folio --}}
        <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 space-y-4">
            <h2 class="text-lg font-semibold">Reservasi Aktif, Aksi Front Office & Guest Folio</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 text-slate-500 text-xs uppercase">
                            <th class="py-2.5 pr-3">Kode</th>
                            <th class="py-2.5 px-3">Tamu</th>
                            <th class="py-2.5 px-3">Kamar</th>
                            <th class="py-2.5 px-3">Periode</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3">Folio (Tagihan / Bayar / Sisa)</th>
                            <th class="py-2.5 pl-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($reservations as $res)
                            <tr class="align-top">
                                <td class="py-3 pr-3 font-mono text-xs">{{ $res->booking_code }}</td>
                                <td class="py-3 px-3">
                                    <div class="font-semibold">{{ $res->guest->full_name }}</div>
                                    <div class="text-xs text-slate-500">{{ strtoupper($res->booking_source) }} {{ $res->ota_or_group_name ? '• '.$res->ota_or_group_name : '' }}</div>
                                    @if($res->guest->preferences)
                                        <div class="text-xs text-blue-700 mt-0.5">CRM: {{ $res->guest->preferences }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3 font-semibold">{{ $res->room->room_number }}</td>
                                <td class="py-3 px-3 text-xs">
                                    {{ $res->check_in_date }} s/d {{ $res->check_out_date }} ({{ $res->nights }} mlm)
                                </td>
                                <td class="py-3 px-3">
                                    <span class="px-2 py-0.5 rounded text-xs font-semibold {{ $res->status === 'checked_in' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $res->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-xs space-y-1">
                                    <div>Tagihan: <b>Rp {{ number_format($res->total_charges, 0, ',', '.') }}</b></div>
                                    <div>Terbayar: <b>Rp {{ number_format($res->total_payments, 0, ',', '.') }}</b></div>
                                    <div class="{{ $res->balance > 0 ? 'text-rose-600 font-semibold' : 'text-emerald-600 font-semibold' }}">
                                        Sisa: Rp {{ number_format($res->balance, 0, ',', '.') }}
                                    </div>

                                    {{-- Tambah Charge / Payment --}}
                                    <form action="{{ route('fo.reservations.folio.add', $res) }}" method="POST" class="flex flex-wrap gap-1 pt-1">
                                        @csrf
                                        <input type="text" name="description" placeholder="Keterangan" required class="border rounded px-2 py-1 text-xs w-28">
                                        <select name="type" class="border rounded px-1 py-1 text-xs">
                                            <option value="charge">Charge</option>
                                            <option value="payment">Bayar</option>
                                        </select>
                                        <select name="payment_method" class="border rounded px-1 py-1 text-xs">
                                            <option value="cash">Cash</option>
                                            <option value="qris">QRIS</option>
                                            <option value="transfer">Transfer</option>
                                            <option value="debit">Debit</option>
                                        </select>
                                        <input type="number" name="amount" placeholder="Nominal" required class="border rounded px-2 py-1 text-xs w-24">
                                        <button type="submit" class="bg-slate-700 text-white px-2 py-1 rounded text-xs">OK</button>
                                    </form>
                                </td>
                                <td class="py-3 pl-3 space-y-2 text-xs">
                                    @if($res->status === 'reserved')
                                        <form action="{{ route('fo.reservations.checkin', $res) }}" method="POST">
                                            @csrf
                                            <button class="w-full bg-blue-600 text-white px-2.5 py-1.5 rounded font-medium">Check-In</button>
                                        </form>
                                    @endif

                                    @if($res->status === 'checked_in')
                                        <form action="{{ route('fo.reservations.checkout', $res) }}" method="POST">
                                            @csrf
                                            <button class="w-full bg-rose-600 text-white px-2.5 py-1.5 rounded font-medium">Check-Out</button>
                                        </form>
                                    @endif

                                    {{-- Room Move --}}
                                    <form action="{{ route('fo.reservations.room-move', $res) }}" method="POST" class="flex gap-1">
                                        @csrf
                                        <select name="new_room_id" class="border rounded px-1.5 py-1 text-xs">
                                            @foreach($vacantCleanRooms as $vRoom)
                                                <option value="{{ $vRoom->id }}">Move {{ $vRoom->room_number }}</option>
                                            @endforeach
                                        </select>
                                        <button class="bg-slate-200 hover:bg-slate-300 px-2 py-1 rounded">Pindah</button>
                                    </form>

                                    {{-- Extend Stay --}}
                                    <form action="{{ route('fo.reservations.extend-stay', $res) }}" method="POST" class="flex gap-1">
                                        @csrf
                                        <input type="date" name="new_check_out_date" min="{{ date('Y-m-d', strtotime($res->check_out_date . ' +1 day')) }}" value="{{ date('Y-m-d', strtotime($res->check_out_date . ' +1 day')) }}" class="border rounded px-1.5 py-1 text-xs">
                                        <button class="bg-indigo-100 hover:bg-indigo-200 text-indigo-900 px-2 py-1 rounded">Extend</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-6 text-center text-slate-400">Belum ada reservasi atau tamu aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Front Office Cash Report Hari Ini & Guest Profile (CRM) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 space-y-3">
                <h2 class="text-lg font-semibold">Front Office Cash Report (Hari Ini)</h2>
                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-3 rounded-lg">
                    <div>Cash: <b>Rp {{ number_format($cashSummary['cash'], 0, ',', '.') }}</b></div>
                    <div>QRIS: <b>Rp {{ number_format($cashSummary['qris'], 0, ',', '.') }}</b></div>
                    <div>Transfer: <b>Rp {{ number_format($cashSummary['transfer'], 0, ',', '.') }}</b></div>
                    <div>Debit: <b>Rp {{ number_format($cashSummary['debit'], 0, ',', '.') }}</b></div>
                </div>
                <div class="text-sm font-bold text-slate-900">
                    Total Pembayaran Masuk Hari Ini: Rp {{ number_format($cashSummary['total'], 0, ',', '.') }}
                </div>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 space-y-3">
                <h2 class="text-lg font-semibold">Guest Profile (CRM)</h2>
                <div class="divide-y divide-slate-100 text-xs max-h-48 overflow-y-auto">
                    @forelse($guests as $guest)
                        <div class="py-2 flex items-center justify-between">
                            <div>
                                <div class="font-semibold text-sm">{{ $guest->full_name }}</div>
                                <div class="text-slate-500">{{ $guest->phone ?? '-' }} • {{ $guest->id_number ?? 'Tanpa NIK' }}</div>
                                @if($guest->preferences)
                                    <div class="text-blue-700">Preferensi: {{ $guest->preferences }}</div>
                                @endif
                            </div>
                            <span class="px-2 py-1 rounded bg-slate-100 font-medium">{{ $guest->reservations_count }}x Menginap</span>
                        </div>
                    @empty
                        <div class="py-4 text-slate-400">Belum ada data tamu tersimpan.</div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</body>
</html>