@extends('backend.layout.app')

@section('content')

@php
    use Carbon\Carbon;
    $endDate = Carbon::now();
    $startDate = Carbon::now()->subDays($days);

    $kriteria = [
        ['nama' => 'C1 (Volume)', 'ket' => 'Bobot kriteria volume penjualan', 'val' => $saw->c1_volume, 'icon' => 'bi-bar-chart-fill', 'badge_bg' => 'linear-gradient(135deg, #334155, #0f172a)', 'text_cls' => 'text-dark'],
        ['nama' => 'C2 (Frekuensi)', 'ket' => 'Bobot kriteria frekuensi transaksi', 'val' => $saw->c2_frekuensi, 'icon' => 'bi-clock-history', 'badge_bg' => 'linear-gradient(135deg, #10b981, #059669)', 'text_cls' => 'text-success'],
        ['nama' => 'C3 (Rasio Stok)', 'ket' => 'Bobot kriteria rasio stok (cost)', 'val' => $saw->c3_rasio, 'icon' => 'bi-box-seam', 'badge_bg' => 'linear-gradient(135deg, #0ea5e9, #0284c7)', 'text_cls' => 'text-info'],
    ];
@endphp

<style>
    .saw-page {
        background-color: #f4f6f9;
        border-radius: 20px;
        padding: 1.5rem;
        color: #1e293b;
    }

    .saw-card {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.035);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .saw-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.06);
    }

    .saw-card-static {
        background: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.06);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.035);
    }

    .saw-icon-box {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        font-size: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.12);
    }

    .saw-period-badge {
        background-color: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 0.45rem 0.95rem;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }

    .saw-control {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #1e293b;
    }

    .saw-control:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
    }

    .saw-header {
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        padding: 1.05rem 1.35rem;
    }

    .saw-table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e2e8f0;
        padding: 0.85rem 0.75rem;
    }

    .saw-table tbody td {
        padding: 0.85rem 0.75rem;
        border-color: #f1f5f9;
        font-size: 0.88rem;
    }

    .saw-table tbody tr:hover {
        background-color: #f8fafc;
    }

    .rank-pill {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 700;
        background-color: #f1f5f9;
        color: #0f172a;
    }
</style>

<div class="saw-page">

    {{-- HEADER & AKSI --}}
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
        <div>
            <div class="text-muted small mb-1"><a href="{{ route('backend.beranda') }}">Home</a> / {{ $judul }}</div>
            <h3 class="fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.02em;">{{ $judul }}</h3>
            <p class="text-muted small mb-2">{{ $subjudul }}</p>

            <span class="saw-period-badge">
                <i class="bi bi-calendar-range text-primary"></i>
                <span>Periode:</span>
                <strong>{{ $startDate->format('d M Y') }}</strong>
                <span>s/d</span>
                <strong>{{ $endDate->format('d M Y') }}</strong>
            </span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            {{-- FILTER PERIODE --}}
            <form action="{{ route('backend.analysis.index') }}" method="GET" class="d-flex align-items-center gap-2 m-0">
                <select name="days" class="form-select saw-control w-auto">
                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>30 Hari</option>
                    <option value="90" {{ $days == 90 ? 'selected' : '' }}>3 Bulan</option>
                    <option value="180" {{ $days == 180 ? 'selected' : '' }}>6 Bulan</option>
                    <option value="365" {{ $days == 365 ? 'selected' : '' }}>1 Tahun</option>
                </select>
                <button type="submit" class="btn btn-primary btn-sm rounded-3 px-3 py-2 fw-medium">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
            </form>

            {{-- REFRESH SAW --}}
            <form action="{{ route('backend.analysis.process') }}" method="POST" class="m-0">
                @csrf
                <input type="hidden" name="days" value="{{ $days }}">
                <button type="submit" class="btn btn-success btn-sm rounded-3 px-3 py-2 fw-medium">
                    <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                </button>
            </form>

            {{-- OPEN MODAL BOBOT --}}
            <button type="button" class="btn btn-dark btn-sm rounded-3 px-3 py-2 fw-medium" data-bs-toggle="modal" data-bs-target="#modalBobot">
                <i class="bi bi-sliders me-1"></i> Bobot
            </button>
        </div>
    </div>

    {{-- ALERT SESSION --}}
    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 shadow-sm d-flex align-items-center mb-3" role="alert">
            <i class="bi bi-check-circle-fill fs-5 me-2"></i>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 rounded-4 shadow-sm d-flex align-items-center mb-3" role="alert">
            <i class="bi bi-exclamation-octagon-fill fs-5 me-2"></i>
            <div>{{ session('error') }}</div>
        </div>
    @endif

    {{-- KARTU BOBOT KRITERIA SAW --}}
    <div class="row g-3 mb-4">
        @foreach($kriteria as $item)
            <div class="col-md-4">
                <div class="saw-card p-3 h-100 d-flex flex-column justify-content-between">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="small fw-semibold text-uppercase {{ $item['text_cls'] }}" style="letter-spacing: 0.04em;">
                                {{ $item['nama'] }}
                            </div>
                            <div class="fs-3 fw-bold mt-1" style="color: #0f172a;">
                                {{ $item['val'] }}
                            </div>
                        </div>
                        <div class="saw-icon-box" style="background: {{ $item['badge_bg'] }};">
                            <i class="bi {{ $item['icon'] }}"></i>
                        </div>
                    </div>
                    <div class="pt-3 mt-3 border-top border-light small text-muted">
                        {{ $item['ket'] }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- TABEL RANKING SAW --}}
    <div class="saw-card-static overflow-hidden">
        <div class="saw-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-1">
            <div>
                <div class="fw-bold" style="color: #0f172a;">
                    <i class="bi bi-trophy-fill text-primary me-1"></i> Ranking SAW (Top 10 Prioritas)
                </div>
                <div class="small text-muted">Urutan prioritas obat berdasarkan nilai preferensi SAW</div>
            </div>
        </div>

        <div class="p-3 pb-2">
            <div class="alert border-0 rounded-3 d-flex align-items-start mb-2 py-2 px-3" style="background-color: #eff6ff; color: #1e3a8a; font-size: 0.85rem;">
                <i class="bi bi-info-circle-fill text-primary fs-5 me-2 mt-0.5"></i>
                <div>
                    <strong>Catatan Sistem:</strong> Daftar peringkat di bawah merupakan <strong>rekomendasi prioritas</strong> berdasarkan perhitungan metode <em>Simple Additive Weighting</em> (SAW). Keputusan akhir pengadaan stok (<em>restock</em>) tetap disesuaikan dengan kebijakan serta pertimbangan pihak apotek.
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table saw-table text-center align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 68px;">Rank</th>
                        <th class="text-start">Obat</th>
                        <th>Volume</th>
                        <th>Frekuensi</th>
                        <th>Stok</th>
                        <th>Score</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($index as $row)
                        @php
                            $score = $row->nilai_saw;

                            $status = $score >= 0.75 ? 'Prioritas Tinggi' :
                                      ($score >= 0.5 ? 'Prioritas Sedang' : 'Prioritas Rendah');

                            $badgeStyle = $score >= 0.75
                                ? 'background-color: #fee2e2; color: #b91c1c;'
                                : ($score >= 0.5
                                    ? 'background-color: #fef3c7; color: #b45309;'
                                    : 'background-color: #dcfce7; color: #15803d;');
                        @endphp

                        <tr>
                            <td>
                                <span class="rank-pill">#{{ $loop->iteration }}</span>
                            </td>

                            <td class="text-start">
                                <div class="fw-semibold text-dark">{{ $row->nama_obat }}</div>
                                <small class="text-muted font-monospace">{{ $row->kode_obat }}</small>
                            </td>

                            <td class="fw-medium">{{ $row->total_volume ?? 0 }}</td>
                            <td class="fw-medium">{{ $row->total_frekuensi ?? 0 }}</td>
                            <td class="text-muted fw-medium">{{ $row->stok }} / {{ $row->stok_maksimal }}</td>

                            <td class="fw-bold font-monospace text-primary">
                                {{ number_format($row->nilai_saw, 4) }}
                            </td>

                            <td>
                                <span class="badge rounded-pill px-3 py-1 fw-semibold" style="{{ $badgeStyle }}">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-muted">
                                Belum ada data ranking SAW untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- ================= MODAL BOBOT ================= --}}
<div class="modal fade" id="modalBobot" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">

            <form action="{{ route('backend.analysis.update', $saw->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header border-0 bg-light px-4 py-3">
                    <h5 class="modal-title fw-bold" style="color: #0f172a;">
                        <i class="bi bi-sliders me-2 text-primary"></i>Atur Bobot SAW
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">C1 Volume</label>
                        <input type="number" step="0.01" class="form-control saw-control"
                               name="c1_volume" value="{{ $saw->c1_volume }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">C2 Frekuensi</label>
                        <input type="number" step="0.01" class="form-control saw-control"
                               name="c2_frekuensi" value="{{ $saw->c2_frekuensi }}">
                    </div>

                    <div class="mb-2">
                        <label class="form-label small fw-semibold text-secondary">C3 Rasio Stok</label>
                        <input type="number" step="0.01" class="form-control saw-control"
                               name="c3_rasio" value="{{ $saw->c3_rasio }}">
                    </div>

                    <div class="small text-muted mt-2">
                        <i class="bi bi-info-circle me-1"></i>Total bobot harus = <strong>1.00</strong>
                    </div>
                </div>

                <div class="modal-footer border-0 bg-light px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 px-4">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div>

@endsection
{{-- @extends('backend.layout.app')

@section('content') --}}

{{-- <div class="container-fluid p-4"> --}}

    {{-- HEADER --}}
    {{-- <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold">{{ $judul }}</h3>
            <p class="text-muted small">{{ $subjudul }}</p>
            @php
                use Carbon\Carbon;
                $endDate = Carbon::now();
                $startDate = Carbon::now()->subDays($days);
            @endphp

            <span class="badge bg-light text-primary border border-primary-subtle px-3 py-2">
                <i class="bi bi-calendar-range me-1"></i> 
                Periode: 
                <strong>{{ $startDate->format('d M Y') }}</strong> 
                s/d 
                <strong>{{ $endDate->format('d M Y') }}</strong>
            </span>
        </div>

        <div class="d-flex gap-2"> --}}

            {{-- REFRESH SAW --}}
            {{-- <form action="{{ route('backend.analysis.process') }}" method="POST">
                @csrf

                <input type="hidden"
                    name="days"
                    value="{{ $days }}">

                <button class="btn btn-success btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Refresh
                </button>
            </form> --}}

            {{-- OPEN MODAL --}}
            {{-- <button class="btn btn-outline-secondary btn-sm" data-bs-toggle="modal" data-bs-target="#modalBobot">
                <i class="bi bi-sliders me-1"></i> Bobot
            </button>

        </div>
    </div> --}}

    {{-- ALERT CARD --}}
    {{-- @if(session('success'))
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body bg-success text-white">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body bg-danger text-white">
                {{ session('error') }}
            </div>
        </div>
    @endif --}}


    {{-- FILTER --}}
    {{-- <form action="{{ route('backend.analysis.index') }}" method="GET" class="mb-3 d-flex gap-2">
        <select name="days" class="form-select w-auto">
            <option value="30" {{ $days == 30 ? 'selected' : '' }}>30 Hari</option>
            <option value="90" {{ $days == 90 ? 'selected' : '' }}>3 Bulan</option>
            <option value="180" {{ $days == 180 ? 'selected' : '' }}>6 Bulan</option>
            <option value="365" {{ $days == 365 ? 'selected' : '' }}>1 Tahun</option>
        </select>

        <button class="btn btn-primary btn-sm">Filter</button>
    </form>
    
    <div class="row">
        @php
            $kriteria = [
                ['nama' => 'C1 (Volume)', 'val' => $saw->c1_volume, 'icon' => 'bi-bar-chart-fill', 'color' => 'primary'],
                ['nama' => 'C2 (Frekuensi)', 'val' => $saw->c2_frekuensi, 'icon' => 'bi-clock-history', 'color' => 'success'],
                ['nama' => 'C3 (Rasio Stok)', 'val' => $saw->c3_rasio, 'icon' => 'bi-box-seam', 'color' => 'info'],
            ];
        @endphp
    
        @foreach($kriteria as $item)
        <div class="col-md-4 mb-4">
            <div class="card border-left-{{ $item['color'] }} shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-{{ $item['color'] }} text-uppercase mb-1">
                                {{ $item['nama'] }}
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $item['val'] }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="bi {{ $item['icon'] }} fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div> --}}

    {{-- TABLE --}}
    {{-- <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-bold">
            Ranking SAW (Top 10 Prioritas)
        </div>

        <div class="card-body pb-2 pt-3">
            <div class="alert alert-info border-0 bg-info-subtle text-dark d-flex align-items-center mb-2 py-2 px-3" role="alert" style="font-size: 0.85rem;">
                <i class="bi bi-info-circle-fill text-info fs-5 me-2"></i>
                <div>
                    <strong>Catatan Sistem:</strong> Daftar peringkat di bawah merupakan <strong>rekomendasi prioritas</strong> berdasarkan perhitungan metode <em>Simple Additive Weighting</em> (SAW). Keputusan akhir pengadaan stok (<em>restock</em>) tetap disesuaikan dengan kebijakan serta pertimbangan pihak apotek.
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle mb-0">
                <thead class="table-light small">
                    <tr>
                        <th>Rank</th>
                        <th class="text-start">Obat</th>
                        <th>Volume</th>
                        <th>Frekuensi</th>
                        <th>Stok</th>
                        <th>Score</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($index as $row)

                    @php
                        $score = $row->nilai_saw;

                        $status = $score >= 0.75 ? 'Prioritas Tinggi' :
                                  ($score >= 0.5 ? 'Prioritas Sedang' : 'Prioritas Rendah');

                        $color = $score >= 0.75 ? 'danger' :
                                 ($score >= 0.5 ? 'warning text-dark' : 'success');
                    @endphp

                    <tr>
                        <td class="fw-bold">#{{ $loop->iteration }}</td>

                        <td class="text-start">
                            <div class="fw-bold">{{ $row->nama_obat }}</div>
                            <small class="text-muted">{{ $row->kode_obat }}</small>
                        </td> --}}

                        {{-- PERUBAHAN --}}
                        {{-- <td>{{ $row->total_volume ?? 0 }}</td>
                        <td>{{ $row->total_frekuensi ?? 0 }}</td> --}}
                        {{-- <td>{{ $row->detailPenjualan->sum('jumlah') }}</td>
                        <td>{{ $row->detailPenjualan->count() }}</td> --}}
                        {{-- <td>{{ $row->stok }} / {{ $row->stok_maksimal }}</td> --}}
                        {{-- <td>
                            @php
                                $c4 = $row->stok > 0 ? ($row->detailPenjualan->sum('jumlah') / $row->stok) : 0;
                            @endphp

                            @if($c4 >= 2)
                                {{ number_format($c4, 2) }} <br>
                                <span class="badge bg-danger">Sangat Tinggi</span>
                            @elseif($c4 > 1)
                                {{ number_format($c4, 2) }} <br>
                                <span class="badge" style="background-color: #fd7e14; color: #fff;">Tinggi</span>
                            @elseif($c4 >= 0.5)
                                {{ number_format($c4, 2) }} <br>
                                <span class="badge bg-warning text-dark">Sedang</span>
                            @else
                                {{ number_format($c4, 2) }} <br>
                                <span class="badge bg-success">Rendah</span>
                            @endif
                        </td> --}}

                        {{-- <td class="fw-bold text-primary">
                            {{ number_format($row->nilai_saw, 4) }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $color }}">
                                {{ $status }}
                            </span>
                        </td>
                    </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div> --}}


{{-- ================= MODAL BOBOT ================= --}}
{{-- <div class="modal fade" id="modalBobot" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('backend.analysis.update', $saw->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title">Atur Bobot SAW</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <div class="mb-2">
                        <label>C1 Volume</label>
                        <input type="number" step="0.01" class="form-control"
                               name="c1_volume" value="{{ $saw->c1_volume }}">
                    </div>

                    <div class="mb-2">
                        <label>C2 Frekuensi</label>
                        <input type="number" step="0.01" class="form-control"
                               name="c2_frekuensi" value="{{ $saw->c2_frekuensi }}">
                    </div>

                    <div class="mb-2">
                        <label>C3 Rasio Stok</label>
                        <input type="number" step="0.01" class="form-control"
                               name="c3_rasio" value="{{ $saw->c3_rasio }}">
                    </div>

                    {{-- <div class="mb-2">
                        <label>C4 Intensitas</label>
                        <input type="number" step="0.01" class="form-control"
                               name="c4_intensitas" value="{{ $saw->c4_intensitas }}">
                    </div> --}}

                    {{-- <small class="text-muted">
                        Total bobot harus = 1.00
                    </small>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>

        </div>
    </div>
</div> --}}

{{-- @endsection --}}