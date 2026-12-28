<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Sales Report (DSR) — Sistem PMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: #ffffff !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .print-only-sheet {
                box-shadow: none !important;
                border: none !important;
                padding: 0 !important;
                margin: 0 !important;
                max-width: 100% !important;
            }
            @page { size: A4 landscape; margin: 14mm; }
        }
    </style>
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">

    {{-- Top Navbar (disembunyikan saat cetak) --}}
    <header class="no-print bg-emerald-950 text-white px-6 py-3.5 shadow-sm flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('fo.payments.index') }}" class="px-3 py-1.5 rounded-lg bg-emerald-800 hover:bg-emerald-700 text-xs font-bold transition">
                ← Kembali ke FO Cashier
            </a>
            <a href="{{ route('fo.index') }}" class="px-3 py-1.5 rounded-lg bg-emerald-900 hover:bg-emerald-800 text-xs font-semibold text-emerald-100 transition">
                Front Office
            </a>
            <div class="ml-2">
                <h1 class="text-sm font-extrabold leading-tight">Daily Sales Report (DSR)</h1>
                <p class="text-[11px] text-emerald-200">Input manual pendapatan &amp; cetak dokumen PDF resmi</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="fillSampleData()" class="px-3 py-1.5 rounded-lg bg-emerald-900 hover:bg-emerald-800 border border-emerald-700 text-xs font-bold text-amber-200 transition">
                Isi Contoh Angka
            </button>
            <button type="button" onclick="resetDsrForm()" class="px-3 py-1.5 rounded-lg bg-rose-500/20 hover:bg-rose-500/30 border border-rose-400/40 text-xs font-bold text-rose-100 transition">
                Reset
            </button>
            <button type="button" onclick="window.print()" class="px-4 py-1.5 rounded-lg bg-amber-400 hover:bg-amber-300 text-emerald-950 text-xs font-extrabold shadow-sm transition">
                🖨️ Cetak / Save PDF
            </button>
        </div>
    </header>

    <main class="max-w-6xl mx-auto p-6 space-y-6">

        {{-- FORM INPUT MANUAL (disembunyikan saat cetak) --}}
        <section class="no-print bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Form Input Manual Daily Sales Report (DSR)</h2>
                    <p class="text-xs text-slate-500">Masukkan nominal dalam Rupiah (Rp). Total Revenue dan pratinjau dokumen di bawah akan otomatis ter-update.</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 self-start">
                    {{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Hotel / Unit</label>
                    <input type="text" id="inp-hotel" value="Hotel PMS Praktikum" oninput="updateDsrPreview()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Laporan (Date)</label>
                    <input type="date" id="inp-date" value="{{ now()->format('Y-m-d') }}" oninput="updateDsrPreview()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nomor Laporan (Opsional)</label>
                    <input type="text" id="inp-docno" value="DSR-{{ now()->format('Ymd') }}-001" oninput="updateDsrPreview()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs font-semibold focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-50 text-slate-700">
                        <tr>
                            <th class="text-left p-2.5 font-extrabold border-b border-slate-200 w-48">Revenue Description</th>
                            <th class="text-right p-2.5 font-extrabold border-b border-slate-200">Revenue Today</th>
                            <th class="text-right p-2.5 font-extrabold border-b border-slate-200">Actual MTD</th>
                            <th class="text-right p-2.5 font-extrabold border-b border-slate-200">Actual YTD</th>
                            <th class="text-right p-2.5 font-extrabold border-b border-slate-200">Budget MTD</th>
                            <th class="text-right p-2.5 font-extrabold border-b border-slate-200">Budget YTD</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr>
                            <td class="p-2.5 font-bold text-slate-800">Room Sales</td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="room-today" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="room-amtd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="room-aytd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="room-bmtd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="room-bytd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                        </tr>
                        <tr>
                            <td class="p-2.5 font-bold text-slate-800">Food &amp; Beverage</td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="fb-today" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="fb-amtd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="fb-aytd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="fb-bmtd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                            <td class="p-2"><input type="number" min="0" step="1000" id="fb-bytd" value="0" oninput="updateDsrPreview()" class="w-full text-right border border-slate-300 rounded-lg px-2 py-1.5 font-mono"></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-1">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Prepared by — Income Audit (Nama)</label>
                    <input type="text" id="sig-income-audit" placeholder="(Nama Income Audit)" oninput="updateDsrPreview()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Checked by — Chief Accounting (Nama)</label>
                    <input type="text" id="sig-chief-acc" placeholder="(Nama Chief Accounting)" oninput="updateDsrPreview()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Approved by — Hotel Manager (Nama)</label>
                    <input type="text" id="sig-hotel-mgr" placeholder="(Nama Hotel Manager)" oninput="updateDsrPreview()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-2 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>
        </section>

        {{-- PRATINJAU DOKUMEN DSR (yang dicetak jadi PDF) --}}
        <section class="print-only-sheet bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-6">
            <div class="border-b-2 border-emerald-900 pb-4 flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-emerald-800" id="pv-hotel">Hotel PMS Praktikum</p>
                    <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">DAILY SALES REPORT (DSR)</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Front Office Cashier — Revenue Summary Report</p>
                </div>
                <div class="text-right text-xs space-y-1">
                    <div><span class="text-slate-500 font-semibold">Date:</span> <span class="font-bold text-slate-900" id="pv-date">{{ now()->format('d F Y') }}</span></div>
                    <div><span class="text-slate-500 font-semibold">Doc No:</span> <span class="font-mono font-bold text-slate-900" id="pv-docno">DSR-{{ now()->format('Ymd') }}-001</span></div>
                    <div><span class="text-slate-500 font-semibold">Currency:</span> <span class="font-bold text-slate-900">IDR (Rp)</span></div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs border-collapse">
                    <thead>
                        <tr class="bg-emerald-900 text-white">
                            <th class="text-left p-3 border border-emerald-900 font-bold uppercase tracking-wider">Revenue Description</th>
                            <th class="text-right p-3 border border-emerald-900 font-bold uppercase tracking-wider">Revenue Today</th>
                            <th class="text-right p-3 border border-emerald-900 font-bold uppercase tracking-wider">Actual MTD</th>
                            <th class="text-right p-3 border border-emerald-900 font-bold uppercase tracking-wider">Actual YTD</th>
                            <th class="text-right p-3 border border-emerald-900 font-bold uppercase tracking-wider">Budget MTD</th>
                            <th class="text-right p-3 border border-emerald-900 font-bold uppercase tracking-wider">Budget YTD</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 border border-slate-300 font-bold text-slate-900">Room Sales</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-room-today">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-room-amtd">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-room-aytd">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-room-bmtd">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-room-bytd">Rp 0</td>
                        </tr>
                        <tr class="bg-slate-50/70 hover:bg-slate-50">
                            <td class="p-3 border border-slate-300 font-bold text-slate-900">Food &amp; Beverage</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-fb-today">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-fb-amtd">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-fb-aytd">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-fb-bmtd">Rp 0</td>
                            <td class="p-3 border border-slate-300 text-right font-mono" id="pv-fb-bytd">Rp 0</td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="bg-emerald-50 text-emerald-950 font-extrabold">
                            <td class="p-3 border border-slate-400 uppercase tracking-wide">Total Revenue</td>
                            <td class="p-3 border border-slate-400 text-right font-mono" id="pv-tot-today">Rp 0</td>
                            <td class="p-3 border border-slate-400 text-right font-mono" id="pv-tot-amtd">Rp 0</td>
                            <td class="p-3 border border-slate-400 text-right font-mono" id="pv-tot-aytd">Rp 0</td>
                            <td class="p-3 border border-slate-400 text-right font-mono" id="pv-tot-bmtd">Rp 0</td>
                            <td class="p-3 border border-slate-400 text-right font-mono" id="pv-tot-bytd">Rp 0</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Blok Tanda Tangan --}}
            <div class="pt-10 grid grid-cols-3 gap-8 text-center text-xs">
                <div class="space-y-16">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wider text-[10px]">Prepared by</p>
                        <p class="font-extrabold text-slate-900 mt-0.5">Income Audit</p>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 mx-6"></div>
                        <p class="mt-1.5 font-bold text-slate-800" id="pv-sig-income-audit">(______________________)</p>
                    </div>
                </div>
                <div class="space-y-16">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wider text-[10px]">Checked by</p>
                        <p class="font-extrabold text-slate-900 mt-0.5">Chief Accounting</p>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 mx-6"></div>
                        <p class="mt-1.5 font-bold text-slate-800" id="pv-sig-chief-acc">(______________________)</p>
                    </div>
                </div>
                <div class="space-y-16">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wider text-[10px]">Approved by</p>
                        <p class="font-extrabold text-slate-900 mt-0.5">Hotel Manager</p>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 mx-6"></div>
                        <p class="mt-1.5 font-bold text-slate-800" id="pv-sig-hotel-mgr">(______________________)</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        function fmtRp(val) {
            const n = Number(val) || 0;
            return 'Rp ' + n.toLocaleString('id-ID');
        }
        function getNum(id) {
            return Number(document.getElementById(id)?.value) || 0;
        }
        function formatDateIndo(iso) {
            if (!iso) return '-';
            const d = new Date(iso + 'T00:00:00');
            return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' });
        }
        function updateDsrPreview() {
            document.getElementById('pv-hotel').textContent = document.getElementById('inp-hotel').value || 'Hotel PMS Praktikum';
            document.getElementById('pv-date').textContent = formatDateIndo(document.getElementById('inp-date').value);
            document.getElementById('pv-docno').textContent = document.getElementById('inp-docno').value || '-';

            ['today', 'amtd', 'aytd', 'bmtd', 'bytd'].forEach(k => {
                const r = getNum('room-' + k);
                const f = getNum('fb-' + k);
                document.getElementById('pv-room-' + k).textContent = fmtRp(r);
                document.getElementById('pv-fb-' + k).textContent = fmtRp(f);
                document.getElementById('pv-tot-' + k).textContent = fmtRp(r + f);
            });

            const s1 = document.getElementById('sig-income-audit').value.trim();
            const s2 = document.getElementById('sig-chief-acc').value.trim();
            const s3 = document.getElementById('sig-hotel-mgr').value.trim();
            document.getElementById('pv-sig-income-audit').textContent = s1 ? s1 : '(______________________)';
            document.getElementById('pv-sig-chief-acc').textContent = s2 ? s2 : '(______________________)';
            document.getElementById('pv-sig-hotel-mgr').textContent = s3 ? s3 : '(______________________)';
        }
        function fillSampleData() {
            document.getElementById('room-today').value = 18500000;
            document.getElementById('room-amtd').value  = 312000000;
            document.getElementById('room-aytd').value  = 3450000000;
            document.getElementById('room-bmtd').value  = 300000000;
            document.getElementById('room-bytd').value  = 3600000000;

            document.getElementById('fb-today').value = 7200000;
            document.getElementById('fb-amtd').value  = 118500000;
            document.getElementById('fb-aytd').value  = 1290000000;
            document.getElementById('fb-bmtd').value  = 125000000;
            document.getElementById('fb-bytd').value  = 1350000000;
            updateDsrPreview();
        }
        function resetDsrForm() {
            ['room', 'fb'].forEach(p => {
                ['today', 'amtd', 'aytd', 'bmtd', 'bytd'].forEach(k => {
                    document.getElementById(p + '-' + k).value = 0;
                });
            });
            updateDsrPreview();
        }
        updateDsrPreview();
    </script>
</body>
</html>