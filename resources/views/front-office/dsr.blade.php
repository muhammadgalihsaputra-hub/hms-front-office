<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Revenue Report — Hotel Politeknik Pajajaran</title>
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
            @page { size: A4 portrait; margin: 10mm; }
            table.report-table th, table.report-table td {
                padding: 3px 6px !important;
                font-size: 9px !important;
                line-height: 1.25 !important;
            }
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
                <h1 class="text-sm font-extrabold leading-tight">Daily Revenue Report</h1>
                <p class="text-[11px] text-emerald-200">Hotel Politeknik Pajajaran — Input manual &amp; cetak PDF</p>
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

    <main class="max-w-7xl mx-auto p-5 space-y-6">

        {{-- FORM INPUT MANUAL (disembunyikan saat cetak) --}}
        <section class="no-print bg-white rounded-2xl border border-slate-200 shadow-sm p-5 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900">Form Input Manual Daily Revenue Report</h2>
                    <p class="text-xs text-slate-500">Masukkan nominal dalam Rupiah (Rp). Semua sub-total, pengurang (Less: Disc &amp; Allowance), Total Nett Revenue, Service Charge, Government Tax, dan Total Gross Revenue otomatis dihitung.</p>
                </div>
                <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 self-start">
                    {{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-5 gap-3">
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Nama Hotel / Unit</label>
                    <input type="text" id="inp-hotel" value="Hotel Politeknik Pajajaran" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Tanggal Laporan</label>
                    <input type="date" id="inp-date" value="{{ now()->format('Y-m-d') }}" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Service Charge (%)</label>
                    <input type="number" min="0" max="100" step="0.1" id="inp-svc-pct" value="10" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs font-mono font-bold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Government Tax (%)</label>
                    <input type="number" min="0" max="100" step="0.1" id="inp-tax-pct" value="11" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs font-mono font-bold">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">No. Dokumen</label>
                    <input type="text" id="inp-docno" value="DRR-{{ now()->format('Ymd') }}-001" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs font-semibold">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Prepared by — Income Audit</label>
                    <input type="text" id="sig-income-audit" placeholder="(Nama Income Audit)" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Checked by — Chief Accounting</label>
                    <input type="text" id="sig-chief-acc" placeholder="(Nama Chief Accounting)" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Approved by — Hotel Manager</label>
                    <input type="text" id="sig-hotel-mgr" placeholder="(Nama Hotel Manager)" oninput="updateReport()"
                        class="w-full border border-slate-300 rounded-xl px-3 py-1.5 text-xs">
                </div>
            </div>

            <div id="input-table-container" class="overflow-x-auto max-h-[420px] overflow-y-auto border border-slate-200 rounded-xl"></div>
        </section>

        {{-- PRATINJAU DOKUMEN RESMI (yang dicetak jadi PDF) --}}
        <section class="print-only-sheet bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
            <div class="border-b-2 border-emerald-900 pb-3 flex items-start justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-emerald-800" id="pv-hotel">Hotel Politeknik Pajajaran</p>
                    <h2 class="text-xl font-extrabold text-slate-900 tracking-tight">DAILY REVENUE REPORT</h2>
                    <p class="text-[11px] text-slate-500">Front Office Cashier — Revenue Summary Report</p>
                </div>
                <div class="text-right text-[11px] space-y-0.5">
                    <div><span class="text-slate-500 font-semibold">Date:</span> <span class="font-bold text-slate-900" id="pv-date">{{ now()->format('d F Y') }}</span></div>
                    <div><span class="text-slate-500 font-semibold">Doc No:</span> <span class="font-mono font-bold text-slate-900" id="pv-docno">DRR-{{ now()->format('Ymd') }}-001</span></div>
                    <div><span class="text-slate-500 font-semibold">Currency:</span> <span class="font-bold text-slate-900">IDR (Rp)</span></div>
                </div>
            </div>

            <div id="preview-table-container" class="overflow-x-auto"></div>

            {{-- Blok Tanda Tangan --}}
            <div class="pt-6 grid grid-cols-3 gap-6 text-center text-xs">
                <div class="space-y-12">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wider text-[10px]">Prepared by</p>
                        <p class="font-extrabold text-slate-900 mt-0.5">Income Audit</p>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 mx-6"></div>
                        <p class="mt-1 font-bold text-slate-800" id="pv-sig-income-audit">(______________________)</p>
                    </div>
                </div>
                <div class="space-y-12">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wider text-[10px]">Checked by</p>
                        <p class="font-extrabold text-slate-900 mt-0.5">Chief Accounting</p>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 mx-6"></div>
                        <p class="mt-1 font-bold text-slate-800" id="pv-sig-chief-acc">(______________________)</p>
                    </div>
                </div>
                <div class="space-y-12">
                    <div>
                        <p class="text-slate-500 font-semibold uppercase tracking-wider text-[10px]">Approved by</p>
                        <p class="font-extrabold text-slate-900 mt-0.5">Hotel Manager</p>
                    </div>
                    <div>
                        <div class="border-b border-slate-400 mx-6"></div>
                        <p class="mt-1 font-bold text-slate-800" id="pv-sig-hotel-mgr">(______________________)</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script>
        const COLS = [
            { key: 'today', label: 'TODAY' },
            { key: 'amtd',  label: 'ACTUAL MTD' },
            { key: 'aytd',  label: 'ACTUAL YTD' },
            { key: 'bmtd',  label: 'BUDGET MTD' },
            { key: 'bytd',  label: 'BUDGET YTD' },
        ];

        const SECTIONS = [
            {
                id: 'room',
                title: 'ROOM SALES',
                totalLabel: 'TOTAL ROOM SALES',
                items: [
                    { id: 'room_revenue',      label: 'ROOM REVENUE' },
                    { id: 'add_room_charge',   label: 'ADDITIONAL ROOM CHARGE' },
                    { id: 'early_ci',          label: 'EARLY C/I' },
                    { id: 'late_co',           label: 'LATE C/O' },
                    { id: 'cancellation_fee',  label: 'CANCELLATION FEE' },
                    { id: 'no_show_fee',       label: 'NO SHOW FEE' },
                    { id: 'room_disc',         label: 'LESS : DISC & ALLOWANCE', isMinus: true },
                ]
            },
            {
                id: 'fb',
                title: 'FOOD & BEVERAGE SALES',
                totalLabel: 'TOTAL FOOD & BEVERAGE SALES',
                items: [
                    { id: 'breakfast',         label: 'BREAKFAST' },
                    { id: 'food_restaurant',   label: 'FOOD RESTAURANT' },
                    { id: 'bev_restaurant',    label: 'BEVERAGE RESTAURANT' },
                    { id: 'food_room_service', label: 'FOOD ROOM SERVICE' },
                    { id: 'bev_room_service',  label: 'BEVERAGE ROOM SERVICE' },
                    { id: 'food_banquet',      label: 'FOOD BANQUET' },
                    { id: 'bev_banquet',       label: 'BEVERAGE BANQUET' },
                    { id: 'other_fb',          label: 'OTHER F & B' },
                    { id: 'fb_disc',           label: 'LESS : DISC & ALLOWANCE', isMinus: true },
                ]
            },
            {
                id: 'other',
                title: 'OTHER INCOME',
                totalLabel: 'TOTAL OTHER INCOME',
                items: [
                    { id: 'telephone',         label: 'TELEPHONE' },
                    { id: 'business_center',   label: 'BUSINESS CENTER' },
                    { id: 'transportation',    label: 'TRANSPORTATION' },
                    { id: 'laundry',           label: 'LAUNDRY' },
                    { id: 'spa',               label: 'SPA' },
                    { id: 'loss_breakage',     label: 'LOSS & BREAKAGE' },
                    { id: 'surcharge_paid',    label: 'SURCHARGE PAID OUT' },
                    { id: 'other_rev_ota',     label: 'OTHER REVENUE OTA' },
                    { id: 'miscellaneous',     label: 'MISCELLANEOUS' },
                    { id: 'other_disc',        label: 'LESS : DISC & ALLOWANCE', isMinus: true },
                ]
            }
        ];

        function buildInputTable() {
            let html = `<table class="w-full text-[11px] border-collapse">
                <thead class="bg-slate-100 text-slate-700 sticky top-0 z-10">
                    <tr>
                        <th class="text-left p-2 border-b border-slate-200 font-extrabold w-64">REVENUE</th>
                        ${COLS.map(c => `<th class="text-right p-2 border-b border-slate-200 font-extrabold">${c.label}</th>`).join('')}
                    </tr>
                </thead><tbody>`;

            SECTIONS.forEach(sec => {
                html += `<tr class="bg-emerald-900/10"><td colspan="6" class="p-2 font-extrabold text-emerald-950 tracking-wide">${sec.title}</td></tr>`;
                sec.items.forEach(it => {
                    html += `<tr class="border-b border-slate-100 hover:bg-slate-50">
                        <td class="p-1.5 pl-4 font-medium ${it.isMinus ? 'italic text-rose-700' : 'text-slate-800'}">${it.label}</td>
                        ${COLS.map(c => `<td class="p-1">
                            <input type="number" min="0" step="1000" id="inp-${it.id}-${c.key}" value="0" oninput="updateReport()"
                                class="w-full text-right border border-slate-300 rounded-md px-2 py-1 font-mono text-[11px] focus:ring-1 focus:ring-emerald-500 focus:outline-none">
                        </td>`).join('')}
                    </tr>`;
                });
            });

            html += `</tbody></table>`;
            document.getElementById('input-table-container').innerHTML = html;
        }

        function buildPreviewTable() {
            let html = `<table class="report-table w-full text-[11px] border-collapse">
                <thead>
                    <tr class="bg-emerald-900 text-white">
                        <th class="text-left p-2 border border-emerald-900 font-extrabold uppercase tracking-wider w-64">REVENUE</th>
                        ${COLS.map(c => `<th class="text-right p-2 border border-emerald-900 font-extrabold uppercase tracking-wider">${c.label}</th>`).join('')}
                    </tr>
                </thead><tbody>`;

            SECTIONS.forEach(sec => {
                html += `<tr class="bg-slate-100"><td colspan="6" class="p-1.5 border border-slate-300 font-extrabold text-slate-900 uppercase tracking-wide">${sec.title}</td></tr>`;
                sec.items.forEach(it => {
                    html += `<tr>
                        <td class="py-1 px-3 border border-slate-300 ${it.isMinus ? 'italic text-slate-700' : 'text-slate-800'}">${it.label}</td>
                        ${COLS.map(c => `<td class="py-1 px-2 border border-slate-300 text-right font-mono" id="pv-${it.id}-${c.key}">0</td>`).join('')}
                    </tr>`;
                });
                html += `<tr class="bg-slate-50 font-extrabold text-slate-900">
                    <td class="p-1.5 border border-slate-400 uppercase">${sec.totalLabel}</td>
                    ${COLS.map(c => `<td class="p-1.5 border border-slate-400 text-right font-mono" id="pv-tot-${sec.id}-${c.key}">0</td>`).join('')}
                </tr>`;
            });

            html += `
                <tr class="bg-emerald-900/10"><td colspan="6" class="p-1.5 border border-slate-400 font-extrabold text-emerald-950 uppercase tracking-wide">TOTAL REVENUE</td></tr>
                <tr class="bg-emerald-50 font-extrabold text-slate-900">
                    <td class="p-1.5 border border-slate-400 uppercase">TOTAL NETT REVENUE</td>
                    ${COLS.map(c => `<td class="p-1.5 border border-slate-400 text-right font-mono" id="pv-nett-${c.key}">0</td>`).join('')}
                </tr>
                <tr>
                    <td class="py-1 px-3 border border-slate-300 font-semibold text-slate-800" id="pv-lbl-svc">SERVICE CHARGE (10%)</td>
                    ${COLS.map(c => `<td class="py-1 px-2 border border-slate-300 text-right font-mono" id="pv-svc-${c.key}">0</td>`).join('')}
                </tr>
                <tr>
                    <td class="py-1 px-3 border border-slate-300 font-semibold text-slate-800" id="pv-lbl-tax">GOVERNMENT TAX (11%)</td>
                    ${COLS.map(c => `<td class="py-1 px-2 border border-slate-300 text-right font-mono" id="pv-tax-${c.key}">0</td>`).join('')}
                </tr>
                <tr class="bg-emerald-900 text-white font-extrabold">
                    <td class="p-2 border border-emerald-900 uppercase">TOTAL GROSS REVENUE</td>
                    ${COLS.map(c => `<td class="p-2 border border-emerald-900 text-right font-mono" id="pv-gross-${c.key}">0</td>`).join('')}
                </tr>
            </tbody></table>`;
            document.getElementById('preview-table-container').innerHTML = html;
        }

        function fmt(val) {
            return Math.round(Number(val) || 0).toLocaleString('id-ID');
        }
        function getVal(id) {
            return Number(document.getElementById(id)?.value) || 0;
        }
        function formatDateIndo(iso) {
            if (!iso) return '-';
            return new Date(iso + 'T00:00:00').toLocaleDateString('en-GB', { day: '2-digit', month: 'long', year: 'numeric' });
        }

        function updateReport() {
            document.getElementById('pv-hotel').textContent = document.getElementById('inp-hotel').value || 'Hotel Politeknik Pajajaran';
            document.getElementById('pv-date').textContent  = formatDateIndo(document.getElementById('inp-date').value);
            document.getElementById('pv-docno').textContent = document.getElementById('inp-docno').value || '-';

            const svcPct = getVal('inp-svc-pct');
            const taxPct = getVal('inp-tax-pct');
            document.getElementById('pv-lbl-svc').textContent = `SERVICE CHARGE (${svcPct}%)`;
            document.getElementById('pv-lbl-tax').textContent = `GOVERNMENT TAX (${taxPct}%)`;

            COLS.forEach(c => {
                let grandNett = 0;
                SECTIONS.forEach(sec => {
                    let secTotal = 0;
                    sec.items.forEach(it => {
                        const v = getVal(`inp-${it.id}-${c.key}`);
                        document.getElementById(`pv-${it.id}-${c.key}`).textContent = it.isMinus && v > 0 ? `(${fmt(v)})` : fmt(v);
                        secTotal += it.isMinus ? -v : v;
                    });
                    document.getElementById(`pv-tot-${sec.id}-${c.key}`).textContent = fmt(secTotal);
                    grandNett += secTotal;
                });

                const svc   = grandNett * (svcPct / 100);
                const tax   = (grandNett + svc) * (taxPct / 100);
                const gross = grandNett + svc + tax;

                document.getElementById(`pv-nett-${c.key}`).textContent  = fmt(grandNett);
                document.getElementById(`pv-svc-${c.key}`).textContent   = fmt(svc);
                document.getElementById(`pv-tax-${c.key}`).textContent   = fmt(tax);
                document.getElementById(`pv-gross-${c.key}`).textContent = fmt(gross);
            });

            const s1 = document.getElementById('sig-income-audit').value.trim();
            const s2 = document.getElementById('sig-chief-acc').value.trim();
            const s3 = document.getElementById('sig-hotel-mgr').value.trim();
            document.getElementById('pv-sig-income-audit').textContent = s1 || '(______________________)';
            document.getElementById('pv-sig-chief-acc').textContent    = s2 || '(______________________)';
            document.getElementById('pv-sig-hotel-mgr').textContent    = s3 || '(______________________)';
        }

        function fillSampleData() {
            const set = (id, t, am, ay, bm, by) => {
                document.getElementById(`inp-${id}-today`).value = t;
                document.getElementById(`inp-${id}-amtd`).value  = am;
                document.getElementById(`inp-${id}-aytd`).value  = ay;
                document.getElementById(`inp-${id}-bmtd`).value  = bm;
                document.getElementById(`inp-${id}-bytd`).value  = by;
            };
            set('room_revenue',     18921425, 271850000, 3100000000, 260000000, 3000000000);
            set('food_restaurant',   2697851,  38000000,  420000000,  35000000,  400000000);
            set('bev_restaurant',      16529,   1200000,   14000000,   1000000,   12000000);
            set('food_room_service',   16529,    950000,   11000000,    900000,   10000000);
            set('bev_room_service',    61983,   1500000,   18000000,   1400000,   16000000);
            set('laundry',             90909,   2200000,   25000000,   2000000,   24000000);
            updateReport();
        }

        function resetDsrForm() {
            SECTIONS.forEach(sec => sec.items.forEach(it => COLS.forEach(c => {
                document.getElementById(`inp-${it.id}-${c.key}`).value = 0;
            })));
            updateReport();
        }

        buildInputTable();
        buildPreviewTable();
        updateReport();
    </script>
</body>
</html>