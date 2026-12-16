<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between w-full simbebas-header-wrap">
            <div>
                <h1 class="page-title">Rekomendasi Tagihan</h1>
                <p class="simbebas-page-subtitle">
                    Pengajuan, telaah, diskresi Inspektur, dan register rekomendasi penagihan OPD
                </p>
            </div>
        </div>
    </x-slot>

    @include('layouts.overview-styles')
    @include('billing-recommendations.index-styles')
    <style>
        .simbebas-header-wrap,
        .simbebas-scope {
            font-family: var(--app-font);
            color: #24364a;
        }
        .simbebas-page-subtitle {
            font-size: 12px;
            line-height: 1.25;
            color: #68788a;
            margin: 2px 0 0;
        }
        .simbebas-eyebrow {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.8px;
            color: #a1bdb2;
        }
        .simbebas-tab-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 22px;
            height: 20px;
            padding: 0 7px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            line-height: 1;
        }
        .simbebas-tab-badge-navy {
            background: #e1e9f1;
            color: #1e3a5f;
        }
        .simbebas-tab-badge-sage {
            background: #edf3f0;
            color: #366c57;
            border: 1px solid #c7dcd3;
        }
        .simbebas-tab-badge-amber {
            background: #fef3c7;
            color: #92400e;
            border: 1px solid #fcd34d;
        }
        .simbebas-tab-badge-rose {
            background: #ffe4e6;
            color: #9f1239;
            border: 1px solid #fda4af;
        }
        .simbebas-btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #1e3a5f;
            color: #ffffff;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            padding: 8px 14px;
            transition: background-color 150ms ease;
            text-decoration: none;
            cursor: pointer;
        }
        .simbebas-btn-primary:hover {
            background: #2d517b;
            color: #ffffff;
        }
        .simbebas-btn-sage {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #438268;
            color: #ffffff;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            padding: 8px 14px;
            transition: background-color 150ms ease;
            text-decoration: none;
            cursor: pointer;
        }
        .simbebas-btn-sage:hover {
            background: #366c57;
            color: #ffffff;
        }
        .simbebas-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            background: #f0f4f8;
            color: #1e3a5f;
            border: 1px solid #c4d3e3;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            padding: 7px 13px;
            transition: background-color 150ms ease;
            text-decoration: none;
            cursor: pointer;
        }
        .simbebas-btn-secondary:hover {
            background: #e1e9f1;
            color: #1e3a5f;
        }
        .simbebas-input {
            background: #fcfdfd;
            border: 1px solid #d9e1e9;
            border-radius: 7px;
            color: #24364a;
            font-size: 12px;
            padding: 8px 12px;
        }
        .simbebas-input:focus {
            background: #ffffff;
            border-color: #759ccc;
            outline: 2px solid rgba(117, 156, 204, 0.25);
            box-shadow: none;
        }
        .simbebas-alert-success {
            background: #edf3f0;
            border: 1px solid #a1bdb2;
            border-radius: 10px;
            color: #366c57;
            padding: 12px 16px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .simbebas-modal-card {
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 13px;
            box-shadow: 0 24px 70px -24px rgba(30, 58, 95, 0.35);
            overflow: hidden;
        }
        .simbebas-modal-header {
            background: linear-gradient(110deg, #102d52, #09646e);
            border-bottom: 3px solid #5eead4;
            padding: 20px 24px;
            color: #ffffff;
        }
        .simbebas-tab-intro {
            padding: 14px 20px;
            background: #ffffff;
            border-bottom: 1px solid #e6ebf0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12px;
            color: #68788a;
        }
        .simbebas-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        .simbebas-table thead th {
            background: #eef4fa;
            color: #40546d;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .035em;
            padding: 12px 18px;
            border-bottom: 1px solid #e2e8ee;
            white-space: nowrap;
        }
        .simbebas-table tbody td {
            padding: 14px 18px;
            border-bottom: 1px solid #edf1f5;
            vertical-align: middle;
            color: #24364a;
        }
        .simbebas-table tbody tr:last-child td {
            border-bottom: 0;
        }
        .simbebas-table tbody tr:hover {
            background: #f8fafc;
        }
        .simbebas-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 600;
            line-height: 1.2;
            white-space: nowrap;
        }
        .simbebas-badge-sage {
            background: #edf3f0;
            color: #366c57;
            border: 1px solid #c7dcd3;
        }
        .simbebas-badge-amber {
            background: #fef8e7;
            color: #92400e;
            border: 1px solid #f3dfb0;
        }
        .simbebas-badge-rose {
            background: #fef2f2;
            color: #9f1239;
            border: 1px solid #f5cdd3;
        }
        .simbebas-btn-danger-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #f5cdd3;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1;
            padding: 7px 12px;
            transition: background-color 150ms ease;
            cursor: pointer;
        }
        .simbebas-btn-danger-soft:hover {
            background: #fee2e2;
        }
        .simbebas-scope button,
        .simbebas-scope a,
        .simbebas-scope input,
        .simbebas-scope select,
        .simbebas-scope textarea {
            outline-offset: 4px;
        }
    </style>

    @php
        $periodeLabel = \App\Models\BillingRecommendation::labelForTargetTriwulan($targetTriwulan);
        $cakupanLabel = \App\Models\BillingRecommendation::cakupanForTargetTriwulan($targetTriwulan);
        $eligibleShare = $opdCandidates->count() ? round($eligibleCount * 100 / $opdCandidates->count(), 1) : 0;
        $defaultTab = ((!$canPropose && !$canReview) || $statusFilter !== '' || ($canReview && $kpi->pending > 0)) ? 'pengajuan' : 'opd';
    @endphp

    <div class="py-5 simbebas-scope" x-data="{
        activeTab: '{{ $defaultTab }}',
        opdSearch: '',
        modalOpen: false,
        discretionOpen: false,
        selected: {
            id: null,
            nama: '',
            pct: 0,
            sp2d: 0,
            akun: 0,
            bukti: 0,
            anggaran: 'Rp 0',
            lengkap: 0,
            tidakLengkap: 0,
            belumDinilai: 0,
            tidakAdaBukti: 0,
            rpLengkap: 'Rp 0',
            rpTidakLengkap: 'Rp 0',
            rpTidakAdaBukti: 'Rp 0'
        },
        openProposeModal(opd) {
            this.selected = opd;
            this.modalOpen = true;
        },
        openDiscretionModal(opd) {
            this.selected = opd;
            this.discretionOpen = true;
        }
    }">
        <div class="w-full mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- Flash & Validation Messages --}}
            @if (session('success'))
                <div class="simbebas-alert-success">
                    <svg class="w-5 h-5 shrink-0" style="color: #438268;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                    {{ $errors->first() }}
                </div>
            @endif

            <section class="spj-overview billing-overview" aria-label="Ringkasan rekomendasi">
                <header class="spj-banner">
                    <div class="spj-identity">
                        <div class="spj-context">
                            <span class="spj-short-name">{{ $tahun }}</span>
                            <span>{{ $cakupanLabel }}</span>
                        </div>
                        <h2>{{ $periodeLabel }}</h2>
                        <p class="billing-rule">Irban dapat mengajukan OPD dengan capaian kumulatif <strong>di atas {{ $minEligibilityLabel }}%</strong>.
                            Inspektur menelaah pengajuan atau menerbitkan rekomendasi melalui diskresi.</p>
                        @if ($canReview)
                            <form method="POST" action="{{ route('billing-recommendations.update-threshold') }}"
                                class="mt-3 inline-flex flex-wrap items-center gap-2 rounded-lg px-3 py-2"
                                style="background: rgba(255,255,255,0.08); border: 1px solid rgba(161,189,178,0.3);">
                                @csrf
                                <label for="min_eligibility_percent" class="text-[11px] font-semibold uppercase tracking-wider" style="color: #c3cfdd;">
                                    Ambang capaian (%)
                                </label>
                                <input id="min_eligibility_percent" type="number" name="min_eligibility_percent"
                                    value="{{ old('min_eligibility_percent', $minEligibilityLabel) }}"
                                    min="0" max="99.9" step="0.1" required
                                    class="w-20 rounded-md border border-slate-300/40 bg-white/95 px-2 py-1 text-xs font-mono font-bold text-slate-900 focus:border-emerald-400 focus:ring-emerald-400">
                                <button type="submit"
                                    onclick="return confirm('Ubah batas minimal capaian rekomendasi tagihan secara global?')"
                                    class="rounded-md px-2.5 py-1 text-xs font-semibold text-white transition-colors"
                                    style="background: #438268;">
                                    Simpan Batas
                                </button>
                            </form>
                        @endif
                    </div>

                    <div class="spj-progress">
                        <div class="spj-dial" style="--done: {{ $eligibleShare }}%">
                            <strong>{{ $opdCandidates->count() ? $eligibleShare . '%' : '–' }}</strong>
                        </div>
                        <div>
                            <h3>OPD memenuhi ambang</h3>
                            <p>{{ $eligibleCount }} dari {{ $opdCandidates->count() }} OPD</p>
                            <span>Capaian &gt; {{ $minEligibilityLabel }}%</span>
                        </div>
                    </div>
                </header>
                <dl class="overview-metrics">
                    <div data-tone="amber"><dt>Menunggu telaah</dt><dd>{{ $kpi->pending }}<small>Antrean Inspektur</small></dd></div>
                    <div data-tone="green"><dt>Rekomendasi terbit</dt><dd>{{ $kpi->approved }}<small>{{ $periodeLabel }}</small></dd></div>
                    <div data-tone="blue"><dt>OPD layak</dt><dd>{{ $eligibleCount }}<small>Capaian &gt; {{ $minEligibilityLabel }}%</small></dd></div>
                    <div data-tone="rose"><dt>OPD belum layak</dt><dd>{{ $ineligibleCount }}<small>Capaian &le; {{ $minEligibilityLabel }}%</small></dd></div>
                </dl>
            </section>

            <div class="spj-ledger billing-ledger">
                <form method="GET" action="{{ route('billing-recommendations.index') }}" class="billing-filters">
                    <div>
                        <label for="billing_tahun">Tahun</label>
                        <select id="billing_tahun" name="tahun" onchange="this.form.submit()" class="simbebas-filter-select">
                            @foreach ($availableYears as $y)
                                <option value="{{ $y }}" @selected((int) $y === (int) $tahun)>{{ $y }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="billing_target_triwulan">Periode rekomendasi</label>
                        <select id="billing_target_triwulan" name="target_triwulan" onchange="this.form.submit()" class="simbebas-filter-select">
                            <option value="2" @selected($targetTriwulan === 2)>Awal Triwulan II (SPJ Trw I)</option>
                            <option value="3" @selected($targetTriwulan === 3)>Awal Triwulan III (Kumulatif Trw I–II)</option>
                            <option value="4" @selected($targetTriwulan === 4)>Awal Triwulan IV (Kumulatif Trw I–III)</option>
                        </select>
                    </div>
                    <div>
                        <label for="billing_status">Status pengajuan</label>
                        <select id="billing_status" name="status" onchange="this.form.submit()" class="simbebas-filter-select">
                            <option value="" @selected($statusFilter === '')>Semua Status</option>
                            <option value="pending" @selected($statusFilter === 'pending')>Menunggu Telaah</option>
                            <option value="approved" @selected($statusFilter === 'approved')>Rekomendasi Telah Terbit</option>
                            <option value="rejected" @selected($statusFilter === 'rejected')>Tidak Layak / Ditolak</option>
                        </select>
                    </div>
                </form>
                <div class="simbebas-tabbar">
                    <button type="button" @click="activeTab = 'pengajuan'" :aria-pressed="activeTab === 'pengajuan'"
                        :class="activeTab === 'pengajuan' ? 'simbebas-tab simbebas-tab-active' : 'simbebas-tab'">
                        <span>Pengajuan &amp; Telaah</span>
                        @if ($kpi->pending > 0)
                            <span class="simbebas-tab-badge simbebas-tab-badge-amber">{{ $kpi->pending }}</span>
                        @else
                            <span class="simbebas-tab-badge simbebas-tab-badge-navy">{{ $recommendations->count() }}</span>
                        @endif
                    </button>

                    <button type="button" @click="activeTab = 'opd'" :aria-pressed="activeTab === 'opd'"
                        :class="activeTab === 'opd' ? 'simbebas-tab simbebas-tab-active' : 'simbebas-tab'">
                        <span>Daftar OPD</span>
                        <span class="simbebas-tab-badge simbebas-tab-badge-navy">{{ $opdCandidates->count() }}</span>
                    </button>

                    <button type="button" @click="activeTab = 'register'" :aria-pressed="activeTab === 'register'"
                        :class="activeTab === 'register' ? 'simbebas-tab simbebas-tab-active-sage' : 'simbebas-tab'">
                        <span>Register terbit</span>
                        <span class="simbebas-tab-badge simbebas-tab-badge-sage">{{ $approvedRegister->count() }}</span>
                    </button>

                    <button type="button" @click="activeTab = 'diskresi'" :aria-pressed="activeTab === 'diskresi'"
                        :class="activeTab === 'diskresi' ? 'simbebas-tab simbebas-tab-active-amber' : 'simbebas-tab'">
                        <span>Diskresi Inspektur</span>
                        <span class="simbebas-tab-badge simbebas-tab-badge-amber">{{ $discretionRegister->count() }}</span>
                    </button>

                    <button type="button" @click="activeTab = 'belum_layak'" :aria-pressed="activeTab === 'belum_layak'"
                        :class="activeTab === 'belum_layak' ? 'simbebas-tab simbebas-tab-active-rose' : 'simbebas-tab'">
                        <span>Belum layak</span>
                        <span class="simbebas-tab-badge simbebas-tab-badge-rose">{{ $ineligibleOpds->count() }}</span>
                    </button>
                </div>

                {{-- TAB 1: Pengajuan & Telaah --}}
                <div x-show="activeTab === 'pengajuan'">
                    <div class="simbebas-tab-intro">
                        <div>
                            Daftar pengajuan rekomendasi penagihan untuk <strong style="color: #1e3a5f;">{{ $periodeLabel }} {{ $tahun }}</strong>
                            ({{ $recommendations->count() }} pengajuan)
                        </div>
                        @if ($kpi->pending > 0)
                            <span class="simbebas-badge simbebas-badge-amber">
                                {{ $kpi->pending }} menunggu telaah Inspektur
                            </span>
                        @endif
                    </div>

                    <div class="overflow-x-auto">
                        <table class="simbebas-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 52px;">No</th>
                                    <th class="text-left">Nama OPD</th>
                                    <th class="text-center" style="width: 110px;">Capaian</th>
                                    <th class="text-left" style="width: 210px;">Diajukan Oleh</th>
                                    <th class="text-center" style="width: 190px;">Status</th>
                                    <th class="text-right" style="width: 210px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recommendations as $idx => $rec)
                                    <tr>
                                        <td data-label="No" class="text-center font-mono text-xs" style="color: #738194;">
                                            {{ $idx + 1 }}
                                        </td>
                                        <td data-label="Nama OPD">
                                            <div class="font-semibold" style="color: #1e3a5f;">{{ $rec->opd->nama_opd }}</div>
                                            @if ($rec->nomor_surat)
                                                <div class="text-xs font-mono mt-0.5" style="color: #438268;">No: {{ $rec->nomor_surat }}</div>
                                            @endif
                                        </td>
                                        <td data-label="Capaian" class="text-center whitespace-nowrap">
                                            <span class="simbebas-badge {{ $rec->persentase_capaian > 80 ? 'simbebas-badge-sage' : 'simbebas-badge-amber' }}">
                                                {{ number_format($rec->persentase_capaian, 1) }}%
                                            </span>
                                        </td>
                                        <td data-label="Diajukan Oleh">
                                            <div class="font-medium text-xs" style="color: #24364a;">{{ $rec->proposer?->name ?? '-' }}</div>
                                            <div class="text-xs mt-0.5" style="color: #738194;">{{ $rec->proposed_at?->format('d/m/Y H:i') }}</div>
                                        </td>
                                        <td data-label="Status" class="text-center whitespace-nowrap">
                                            @if ($rec->status === 'approved')
                                                <span class="simbebas-badge simbebas-badge-sage">
                                                    Rekomendasi Telah Terbit
                                                </span>
                                            @elseif ($rec->status === 'rejected')
                                                <span class="simbebas-badge simbebas-badge-rose">
                                                    Tidak Layak
                                                </span>
                                            @else
                                                <span class="simbebas-badge simbebas-badge-amber">
                                                    Menunggu Telaah
                                                </span>
                                            @endif
                                        </td>
                                        <td data-label="Aksi" class="text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <a href="{{ route('billing-recommendations.show', $rec) }}"
                                                    class="{{ ($canReview && $rec->status === 'pending') ? 'simbebas-btn-primary' : 'simbebas-btn-secondary' }}">
                                                    {{ ($canReview && $rec->status === 'pending') ? 'Telaah' : 'Detail' }}
                                                </a>
                                                @if ($rec->status === 'approved')
                                                    <a href="{{ route('billing-recommendations.pdf', $rec) }}" target="_blank"
                                                        class="simbebas-btn-sage">
                                                        Cetak PDF
                                                    </a>
                                                @endif
                                                @if ($canPropose && $rec->status === 'pending' && (auth()->user()->hasRole('admin') || (int) $rec->proposed_by === (int) auth()->id()))
                                                    <form method="POST" action="{{ route('billing-recommendations.destroy', $rec) }}" class="inline-flex m-0" onsubmit="return confirm('Batalkan pengajuan rekomendasi untuk OPD ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="simbebas-btn-danger-soft">
                                                            Batalkan
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center" style="padding: 40px 20px; color: #68788a;">
                                            Tidak ada pengajuan rekomendasi yang menunggu telaah pada periode <strong style="color: #1e3a5f;">{{ $periodeLabel }} {{ $tahun }}</strong>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB 2: Daftar Seluruh OPD (dengan Pencarian Cepat + Diskresi Inspektur) --}}
                <div x-show="activeTab === 'opd'" style="display:none;">
                    <div class="simbebas-tab-intro">
                        <div>
                            Menampilkan seluruh OPD untuk <strong style="color: #1e3a5f;">{{ $cakupanLabel }} {{ $tahun }}</strong>
                            @if ($canReview)
                                &bull; <span class="text-amber-700 font-semibold">Inspektur dapat menerbitkan rekomendasi diskresi bagi OPD &le; {{ $minEligibilityLabel }}%.</span>
                            @endif
                        </div>
                        <div class="w-full sm:w-72">
                            <input type="text" aria-label="Cari nama OPD" x-model="opdSearch" placeholder="Cari nama OPD..."
                                class="w-full simbebas-input">
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="simbebas-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 52px;">No</th>
                                    <th class="text-left">Nama OPD</th>
                                    <th class="text-right" style="width: 170px;">Dana Cair (SP2D)</th>
                                    <th class="text-center" style="width: 165px;">Capaian Kumulatif</th>
                                    <th class="text-right" style="width: 240px;">Status / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($opdCandidates as $i => $row)
                                    @php
                                        $barColor = $row->is_eligible ? 'bg-emerald-500' : ($row->persentase >= 40 ? 'bg-amber-500' : 'bg-rose-500');
                                        $textColor = $row->is_eligible ? 'text-emerald-700' : ($row->persentase >= 40 ? 'text-amber-700' : 'text-rose-700');
                                        $opdModalPayload = [
                                            'id' => $row->opd->id,
                                            'nama' => $row->opd->nama_opd,
                                            'pct' => $row->persentase,
                                            'sp2d' => $row->total_sp2d,
                                            'akun' => $row->total_akun,
                                            'bukti' => $row->akun_dengan_bukti,
                                            'anggaran' => 'Rp ' . number_format($row->total_anggaran, 0, ',', '.'),
                                            'lengkap' => $row->akun_lengkap,
                                            'tidakLengkap' => $row->akun_perlu_perbaikan,
                                            'belumDinilai' => $row->akun_belum_dinilai,
                                            'tidakAdaBukti' => $row->akun_tidak_ada_bukti,
                                            'rpLengkap' => 'Rp ' . number_format($row->anggaran_lengkap + $row->anggaran_belum_dibelanjakan, 0, ',', '.'),
                                            'rpTidakLengkap' => 'Rp ' . number_format($row->anggaran_tidak_lengkap, 0, ',', '.'),
                                            'rpTidakAdaBukti' => 'Rp ' . number_format($row->anggaran_belum_ada_bukti, 0, ',', '.'),
                                        ];
                                    @endphp
                                    <tr data-search="{{ mb_strtolower($row->opd->nama_opd) }}"
                                        x-show="opdSearch === '' || $el.dataset.search.includes(opdSearch.toLowerCase())">
                                        <td data-label="No" class="text-center font-mono text-xs" style="color: #738194;">{{ $i + 1 }}</td>
                                        <td data-label="Nama OPD">
                                            <div class="font-semibold" style="color: #1e3a5f;">{{ $row->opd->nama_opd }}</div>
                                            <div class="text-xs mt-0.5" style="color: #738194;">
                                                {{ $row->total_sp2d }} SP2D &bull; {{ $row->akun_dengan_bukti }}/{{ $row->total_akun }} akun tuntas
                                            </div>
                                        </td>
                                        <td data-label="Dana Cair (SP2D)" class="text-right font-mono text-xs whitespace-nowrap" style="color: #24364a;">
                                            Rp {{ number_format($row->total_anggaran, 0, ',', '.') }}
                                        </td>
                                        <td data-label="Capaian Kumulatif" class="text-center whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <div class="w-20 h-2 bg-slate-200 rounded-full overflow-hidden">
                                                    <div class="h-full {{ $barColor }} rounded-full" style="width: {{ min(100, $row->persentase) }}%"></div>
                                                </div>
                                                <span class="text-xs font-bold {{ $textColor }} w-11 text-right">{{ number_format($row->persentase, 1) }}%</span>
                                            </div>
                                        </td>
                                        <td data-label="Status / Aksi" class="text-right whitespace-nowrap">
                                            @if ($row->existing && $row->existing->status === 'approved')
                                                <div class="inline-flex items-center justify-end gap-2">
                                                    <div class="text-right">
                                                        <span class="simbebas-badge simbebas-badge-sage">
                                                            Rekomendasi Telah Terbit
                                                        </span>
                                                        <div class="text-xs font-mono mt-0.5" style="color: #738194;">{{ $row->existing->nomor_surat }}</div>
                                                    </div>
                                                    <a href="{{ route('billing-recommendations.pdf', $row->existing) }}" target="_blank"
                                                        class="simbebas-btn-sage">
                                                        PDF
                                                    </a>
                                                </div>
                                            @elseif ($row->existing && $row->existing->status === 'pending')
                                                <div class="inline-flex items-center justify-end gap-2">
                                                    <span class="simbebas-badge simbebas-badge-amber">
                                                        Menunggu Telaah
                                                    </span>
                                                    @if ($canReview)
                                                        <a href="{{ route('billing-recommendations.show', $row->existing) }}"
                                                            class="simbebas-btn-primary">
                                                            Telaah
                                                        </a>
                                                    @elseif (!$canPropose)
                                                        <a href="{{ route('billing-recommendations.show', $row->existing) }}"
                                                            class="simbebas-btn-secondary">Detail</a>
                                                    @endif
                                                </div>
                                            @elseif ($row->can_submit && $canPropose)
                                                <button type="button"
                                                    data-opd="{{ json_encode($opdModalPayload) }}"
                                                    @click="openProposeModal(JSON.parse($el.dataset.opd))"
                                                    class="simbebas-btn-primary">
                                                    {{ $row->existing ? 'Ajukan Ulang' : 'Ajukan Rekomendasi' }}
                                                </button>
                                            @elseif ($row->is_eligible)
                                                <span class="simbebas-badge simbebas-badge-sage">
                                                    Layak (&gt; {{ $minEligibilityLabel }}%) &bull; Menunggu Irban
                                                </span>
                                            @elseif ($canReview)
                                                <button type="button"
                                                    data-opd="{{ json_encode($opdModalPayload) }}"
                                                    @click="openDiscretionModal(JSON.parse($el.dataset.opd))"
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-amber-500 text-slate-950 hover:bg-amber-600 transition-colors"
                                                    title="Kewenangan diskresi Inspektur untuk OPD dengan capaian &le; {{ $minEligibilityLabel }}%">
                                                    Terbitkan (Diskresi)
                                                </button>
                                            @else
                                                <span class="simbebas-badge simbebas-badge-rose">
                                                    Belum Layak (&le; {{ $minEligibilityLabel }}%)
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center" style="padding: 40px 20px; color: #68788a;">Tidak ada data OPD.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- TAB 3: Register Rekomendasi Terbit --}}
                <div x-show="activeTab === 'register'" style="display:none;">
                    <div class="simbebas-tab-intro">
                        <div>
                            Register surat rekomendasi tagihan yang telah terbit pada tahun <strong style="color: #1e3a5f;">{{ $tahun }}</strong>
                            ({{ $approvedRegister->count() }} surat)
                        </div>
                        <span class="simbebas-badge simbebas-badge-sage">
                            Register Resmi Terbit
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="simbebas-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 68px;">Urut</th>
                                    <th class="text-left" style="width: 210px;">Nomor Surat</th>
                                    <th class="text-left">Nama OPD</th>
                                    <th class="text-center" style="width: 150px;">Periode</th>
                                    <th class="text-left" style="width: 190px;">Tgl Terbit / Inspektur</th>
                                    <th class="text-right" style="width: 190px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($approvedRegister as $idx => $reg)
                                    <tr>
                                        <td data-label="Urut" class="text-center font-bold font-mono text-xs" style="color: #438268;">{{ str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT) }}</td>
                                        <td data-label="Nomor Surat" class="font-mono text-xs font-semibold whitespace-nowrap" style="color: #1e3a5f;">{{ $reg->nomor_surat }}</td>
                                        <td data-label="Nama OPD" class="font-semibold" style="color: #1e3a5f;">{{ $reg->opd->nama_opd }}</td>
                                        <td data-label="Periode" class="text-center whitespace-nowrap text-xs" style="color: #24364a;">{{ $reg->periodeLabel() }}</td>
                                        <td data-label="Tgl Terbit / Inspektur" class="whitespace-nowrap">
                                            <div class="text-xs font-medium" style="color: #24364a;">{{ $reg->reviewed_at?->format('d/m/Y H:i') }}</div>
                                            <div class="text-xs mt-0.5" style="color: #738194;">{{ $reg->reviewer?->name ?? 'Inspektur' }}</div>
                                        </td>
                                        <td data-label="Aksi" class="text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <a href="{{ route('billing-recommendations.show', $reg) }}"
                                                    class="simbebas-btn-secondary">
                                                    Detail
                                                </a>
                                                <a href="{{ route('billing-recommendations.pdf', $reg) }}" target="_blank"
                                                    class="simbebas-btn-sage">
                                                    Cetak PDF
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center" style="padding: 40px 20px; color: #68788a;">
                                            Belum ada rekomendasi tagihan yang terbit pada tahun <strong style="color: #1e3a5f;">{{ $tahun }}</strong>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- TAB 4: Diskresi Inspektur --}}
                <div x-show="activeTab === 'diskresi'" style="display:none;">
                    <div class="simbebas-tab-intro">
                        <div>
                            Daftar rekomendasi yang diterbitkan langsung atas kewenangan diskresi Inspektur tahun <strong style="color: #1e3a5f;">{{ $tahun }}</strong>
                            ({{ $discretionRegister->count() }} OPD)
                        </div>
                        <span class="simbebas-badge simbebas-badge-amber">
                            Kewenangan Diskresi Inspektur
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="simbebas-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 52px;">No</th>
                                    <th class="text-left" style="min-width: 240px;">Nama OPD &amp; Nomor Surat</th>
                                    <th class="text-center" style="width: 150px;">Periode / Capaian</th>
                                    <th class="text-left" style="min-width: 220px;">Dasar Pertimbangan Inspektur</th>
                                    <th class="text-left" style="width: 170px;">Tgl Terbit</th>
                                    <th class="text-right" style="width: 185px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($discretionRegister as $idx => $disc)
                                    <tr>
                                        <td data-label="No" class="text-center font-mono text-xs font-semibold text-amber-700">{{ $idx + 1 }}</td>
                                        <td data-label="Nama OPD &amp; Nomor Surat">
                                            <div class="font-semibold leading-snug" style="color: #1e3a5f;">{{ $disc->opd->nama_opd }}</div>
                                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                                <span class="font-mono text-xs" style="color: #438268;">{{ $disc->nomor_surat }}</span>
                                                <span class="simbebas-badge simbebas-badge-amber" style="padding: 2px 8px; font-size: 10px;">
                                                    Diskresi
                                                </span>
                                            </div>
                                        </td>
                                        <td data-label="Periode / Capaian" class="text-center whitespace-nowrap">
                                            <div class="text-xs font-semibold" style="color: #24364a;">{{ $disc->periodeLabel() }}</div>
                                            <div class="mt-1">
                                                <span class="simbebas-badge simbebas-badge-rose">
                                                    {{ number_format($disc->persentase_capaian, 1) }}%
                                                </span>
                                            </div>
                                        </td>
                                        <td data-label="Dasar Pertimbangan Inspektur" style="max-width: 280px;">
                                            <div class="text-xs leading-relaxed line-clamp-2" style="color: #68788a;" title="{{ $disc->catatan_inspektur }}">
                                                {{ $disc->catatan_inspektur ?: '-' }}
                                            </div>
                                        </td>
                                        <td data-label="Tgl Terbit" class="whitespace-nowrap">
                                            <div class="text-xs font-medium" style="color: #24364a;">{{ $disc->reviewed_at?->format('d/m/Y H:i') }}</div>
                                            <div class="text-xs mt-0.5" style="color: #738194;">{{ $disc->reviewer?->name ?? 'Inspektur' }}</div>
                                        </td>
                                        <td data-label="Aksi" class="text-right whitespace-nowrap">
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <a href="{{ route('billing-recommendations.show', $disc) }}"
                                                    class="simbebas-btn-secondary">
                                                    Detail
                                                </a>
                                                <a href="{{ route('billing-recommendations.pdf', $disc) }}" target="_blank"
                                                    class="simbebas-btn-sage">
                                                    Cetak PDF
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center" style="padding: 40px 20px; color: #68788a;">
                                            Belum ada OPD yang mendapatkan rekomendasi melalui kewenangan diskresi Inspektur pada tahun <strong style="color: #1e3a5f;">{{ $tahun }}</strong>.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- TAB 5: OPD Belum Bisa Dapat Rekomendasi (<= 80%) --}}
                <div x-show="activeTab === 'belum_layak'" style="display:none;">
                    <div class="simbebas-tab-intro">
                        <div>
                            Daftar OPD dengan capaian kumulatif <strong class="text-rose-700">&le; {{ $minEligibilityLabel }}%</strong> pada <strong style="color: #1e3a5f;">{{ $cakupanLabel }} {{ $tahun }}</strong> yang belum memenuhi syarat pengajuan Irban.
                        </div>
                        <div class="w-full sm:w-72">
                            <input type="text" aria-label="Cari nama OPD" x-model="opdSearch" placeholder="Cari nama OPD..."
                                class="w-full simbebas-input">
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="simbebas-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 52px;">No</th>
                                    <th class="text-left">Nama OPD</th>
                                    <th class="text-right" style="width: 170px;">Dana Cair (SP2D)</th>
                                    <th class="text-center" style="width: 160px;">Rincian Bukti (L / TL / TB)</th>
                                    <th class="text-center" style="width: 155px;">Capaian</th>
                                    <th class="text-right" style="width: 190px;">Status / Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ineligibleOpds as $i => $row)
                                    @php
                                        $barColor = $row->persentase >= 40 ? 'bg-amber-500' : 'bg-rose-500';
                                        $textColor = $row->persentase >= 40 ? 'text-amber-700' : 'text-rose-700';
                                        $opdModalPayload = [
                                            'id' => $row->opd->id,
                                            'nama' => $row->opd->nama_opd,
                                            'pct' => $row->persentase,
                                            'sp2d' => $row->total_sp2d,
                                            'akun' => $row->total_akun,
                                            'bukti' => $row->akun_dengan_bukti,
                                            'anggaran' => 'Rp ' . number_format($row->total_anggaran, 0, ',', '.'),
                                            'lengkap' => $row->akun_lengkap,
                                            'tidakLengkap' => $row->akun_perlu_perbaikan,
                                            'belumDinilai' => $row->akun_belum_dinilai,
                                            'tidakAdaBukti' => $row->akun_tidak_ada_bukti,
                                            'rpLengkap' => 'Rp ' . number_format($row->anggaran_lengkap + $row->anggaran_belum_dibelanjakan, 0, ',', '.'),
                                            'rpTidakLengkap' => 'Rp ' . number_format($row->anggaran_tidak_lengkap, 0, ',', '.'),
                                            'rpTidakAdaBukti' => 'Rp ' . number_format($row->anggaran_belum_ada_bukti, 0, ',', '.'),
                                        ];
                                    @endphp
                                    <tr data-search="{{ mb_strtolower($row->opd->nama_opd) }}"
                                        x-show="opdSearch === '' || $el.dataset.search.includes(opdSearch.toLowerCase())">
                                        <td data-label="No" class="text-center font-mono text-xs" style="color: #738194;">{{ $i + 1 }}</td>
                                        <td data-label="Nama OPD">
                                            <div class="font-semibold" style="color: #1e3a5f;">{{ $row->opd->nama_opd }}</div>
                                            <div class="text-xs mt-0.5" style="color: #738194;">
                                                {{ $row->total_sp2d }} SP2D &bull; {{ $row->akun_dengan_bukti }}/{{ $row->total_akun }} akun tuntas
                                            </div>
                                        </td>
                                        <td data-label="Dana Cair (SP2D)" class="text-right font-mono text-xs whitespace-nowrap" style="color: #24364a;">
                                            Rp {{ number_format($row->total_anggaran, 0, ',', '.') }}
                                        </td>
                                        <td data-label="Rincian Bukti (L / TL / TB)" class="text-center text-xs whitespace-nowrap">
                                            <span class="font-semibold" style="color: #438268;" title="Lengkap">{{ $row->akun_lengkap }}</span> /
                                            <span class="font-semibold text-amber-700" title="Tidak Lengkap">{{ $row->akun_perlu_perbaikan }}</span> /
                                            <span class="font-semibold text-rose-700" title="Tidak Ada Bukti">{{ $row->akun_tidak_ada_bukti }}</span>
                                        </td>
                                        <td data-label="Capaian" class="text-center whitespace-nowrap">
                                            <div class="inline-flex items-center gap-2">
                                                <div class="w-20 h-2 bg-slate-200 rounded-full overflow-hidden">
                                                    <div class="h-full {{ $barColor }} rounded-full" style="width: {{ min(100, $row->persentase) }}%"></div>
                                                </div>
                                                <span class="text-xs font-bold {{ $textColor }} w-11 text-right">{{ number_format($row->persentase, 1) }}%</span>
                                            </div>
                                        </td>
                                        <td data-label="Status / Aksi" class="text-right whitespace-nowrap">
                                            @if ($canReview)
                                                <button type="button"
                                                    data-opd="{{ json_encode($opdModalPayload) }}"
                                                    @click="openDiscretionModal(JSON.parse($el.dataset.opd))"
                                                    class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold bg-amber-500 text-slate-950 hover:bg-amber-600 transition-colors">
                                                    Terbitkan (Diskresi)
                                                </button>
                                            @else
                                                <span class="simbebas-badge simbebas-badge-rose">
                                                    Belum Layak (&le; {{ $minEligibilityLabel }}%)
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center font-medium" style="padding: 40px 20px; color: #438268;">
                                            Seluruh OPD sudah memenuhi syarat (&gt; {{ $minEligibilityLabel }}%) atau telah mendapatkan rekomendasi pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- Modal 1: Pengajuan Rekomendasi (Irban/Admin) --}}
        @if ($canPropose)
            <div x-show="modalOpen"
                @keydown.escape.window="modalOpen = false"
                style="display:none; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 overflow-y-auto">
                <div @click.away="modalOpen = false"
                    class="simbebas-modal-card max-w-2xl w-full my-auto">

                    <div class="simbebas-modal-header">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="simbebas-eyebrow">
                                    Pengajuan Rekomendasi Tagihan &bull; {{ $periodeLabel }} {{ $tahun }}
                                </div>
                                <h3 class="text-base sm:text-lg font-semibold text-white mt-1" x-text="selected.nama"></h3>
                                <p class="text-xs mt-0.5" style="color: #c3cfdd;">{{ $cakupanLabel }}</p>
                            </div>
                            <button type="button" @click="modalOpen = false" class="text-slate-300 hover:text-white p-1.5 rounded-lg hover:bg-white/10">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('billing-recommendations.store') }}" class="p-6 space-y-5">
                        @csrf
                        <input type="hidden" name="opd_id" :value="selected.id">
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input type="hidden" name="target_triwulan" value="{{ $targetTriwulan }}">

                        <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Dana Telah Cair (SP2D)</div>
                                <div class="text-lg font-extrabold text-slate-900 font-mono mt-0.5" x-text="selected.anggaran"></div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    <strong x-text="selected.sp2d + ' SP2D'"></strong> &bull;
                                    <strong x-text="selected.bukti + ' / ' + selected.akun"></strong> akun tuntas
                                </div>
                            </div>
                            <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">Memenuhi Syarat (&gt; {{ $minEligibilityLabel }}%)</span>
                                <div class="text-2xl font-extrabold text-emerald-600 mt-1" x-text="Number(selected.pct).toFixed(1) + '%'"></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div class="rounded-xl bg-emerald-50/70 border border-emerald-200 p-3.5">
                                <div class="text-[11px] font-bold uppercase text-emerald-700">Bukti Lengkap</div>
                                <div class="text-xl font-extrabold text-emerald-700 mt-1"><span x-text="selected.lengkap"></span> <span class="text-xs font-normal">akun</span></div>
                                <div class="text-[11px] font-mono text-emerald-800/80 mt-1 truncate" x-text="selected.rpLengkap"></div>
                            </div>
                            <div class="rounded-xl bg-amber-50/70 border border-amber-200 p-3.5">
                                <div class="text-[11px] font-bold uppercase text-amber-700">Tidak Lengkap</div>
                                <div class="text-xl font-extrabold text-amber-700 mt-1"><span x-text="selected.tidakLengkap"></span> <span class="text-xs font-normal">akun</span></div>
                                <div class="text-[11px] font-mono text-amber-800/80 mt-1 truncate" x-text="selected.rpTidakLengkap"></div>
                            </div>
                            <div class="rounded-xl bg-rose-50/70 border border-rose-200 p-3.5">
                                <div class="text-[11px] font-bold uppercase text-rose-700">Tidak Ada Bukti</div>
                                <div class="text-xl font-extrabold text-rose-700 mt-1"><span x-text="selected.tidakAdaBukti"></span> <span class="text-xs font-normal">akun</span></div>
                                <div class="text-[11px] font-mono text-rose-800/80 mt-1 truncate" x-text="selected.rpTidakAdaBukti"></div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Catatan Pengajuan Irban (Opsional)</label>
                            <textarea name="catatan_irban" rows="3" maxlength="2000"
                                placeholder="Tuliskan ringkasan hasil reviu untuk telaah Inspektur..."
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-2 border-t" style="border-color: #e6ebf0;">
                            <button type="button" @click="modalOpen = false" class="px-4 py-2 simbebas-btn-secondary">Batal</button>
                            <button type="submit" class="px-5 py-2 simbebas-btn-primary">Kirim ke Inspektur</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        {{-- Modal 2: Penerbitan Rekomendasi Diskresi (Khusus Inspektur & Admin) --}}
        @if ($canReview)
            <div x-show="discretionOpen"
                @keydown.escape.window="discretionOpen = false"
                style="display:none; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 overflow-y-auto">
                <div @click.away="discretionOpen = false"
                    class="simbebas-modal-card max-w-2xl w-full my-auto">

                    <div class="simbebas-modal-header">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold uppercase bg-amber-400 text-slate-950">
                                    Kewenangan Diskresi Inspektur
                                </span>
                                <h3 class="text-base sm:text-lg font-semibold text-white mt-1.5" x-text="selected.nama"></h3>
                                <p class="text-xs mt-0.5" style="color: #c3cfdd;">{{ $periodeLabel }} {{ $tahun }} &bull; {{ $cakupanLabel }}</p>
                            </div>
                            <button type="button" @click="discretionOpen = false" class="text-slate-300 hover:text-white p-1.5 rounded-lg hover:bg-white/10">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('billing-recommendations.direct-approve') }}" class="p-6 space-y-4">
                        @csrf
                        <input type="hidden" name="opd_id" :value="selected.id">
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <input type="hidden" name="target_triwulan" value="{{ $targetTriwulan }}">

                        <div class="rounded-xl bg-amber-50 border border-amber-200 p-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-xs font-bold text-amber-900">Capaian OPD ini masih di bawah ambang batas (&le; {{ $minEligibilityLabel }}%)</div>
                                <div class="text-xs text-amber-800 mt-0.5">
                                    Dana Cair: <strong class="font-mono" x-text="selected.anggaran"></strong> &bull;
                                    Lengkap: <strong x-text="selected.lengkap"></strong> &bull;
                                    Tdk Lengkap: <strong x-text="selected.tidakLengkap"></strong> &bull;
                                    Tdk Ada Bukti: <strong x-text="selected.tidakAdaBukti"></strong>
                                </div>
                            </div>
                            <div class="text-2xl font-black text-rose-600 font-mono" x-text="Number(selected.pct).toFixed(1) + '%'"></div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nomor Surat Rekomendasi (Urut Otomatis #{{ str_pad((string) $nextApprovedSeq, 3, '0', STR_PAD_LEFT) }})
                            </label>
                            <input type="text" name="nomor_surat" value="{{ $suggestedNomorSurat }}" maxlength="120"
                                class="w-full rounded-xl border-slate-300 text-sm font-mono focus:border-brand-500 focus:ring-brand-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Alasan / Dasar Pertimbangan Inspektur <span class="text-rose-600">*</span>
                            </label>
                            <textarea name="catatan_inspektur" rows="3" required maxlength="2000"
                                placeholder="Wajib diisi: jelaskan dasar pertimbangan pemberian rekomendasi diskresi bagi OPD ini..."
                                class="w-full rounded-xl border-slate-300 text-sm focus:border-brand-500 focus:ring-brand-500"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2.5 pt-2 border-t" style="border-color: #e6ebf0;">
                            <button type="button" @click="discretionOpen = false" class="px-4 py-2 simbebas-btn-secondary">Batal</button>
                            <button type="submit"
                                onclick="return confirm('Terbitkan rekomendasi tagihan secara langsung atas kewenangan diskresi Inspektur?')"
                                class="px-5 py-2 simbebas-btn-sage">
                                Terbitkan Rekomendasi (Diskresi)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
