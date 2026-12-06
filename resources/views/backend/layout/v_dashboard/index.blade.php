@extends('backend.layout.app')
@section('content')

<style>
    :root {
        --dash-bg: #f4f6f9;
        --dash-surface: #ffffff;
        --dash-border: rgba(15, 23, 42, 0.06);
        --dash-text: #1e293b;
        --dash-muted: #64748b;
        --dash-dark-icon: #1e293b;
    }

    .sobat-dashboard {
        background-color: var(--dash-bg);
        border-radius: 20px;
        padding: 1.5rem;
        color: var(--dash-text);
    }

    .dash-card {
        background: var(--dash-surface);
        border: 1px solid var(--dash-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.035);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    .dash-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.065);
    }

    .dash-card-static {
        background: var(--dash-surface);
        border: 1px solid var(--dash-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.035);
    }

    .stat-label {
        font-size: 0.8rem;
        font-weight: 500;
        color: var(--dash-muted);
        margin-bottom: 0.25rem;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.15;
        letter-spacing: -0.02em;
        color: #0f172a;
    }

    .stat-value-sm {
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -0.015em;
        color: #0f172a;
    }

    .stat-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #ffffff;
        flex-shrink: 0;
        box-shadow: 0 6px 14px rgba(15, 23, 42, 0.14);
    }

    .icon-dark { background: linear-gradient(135deg, #334155, #0f172a); }
    .icon-emerald { background: linear-gradient(135deg, #10b981, #059669); }
    .icon-rose { background: linear-gradient(135deg, #ef4444, #dc2626); }
    .icon-amber { background: linear-gradient(135deg, #f59e0b, #d97706); }

    .dash-select {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.55rem 0.9rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: #1e293b;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .dash-select:focus {
        border-color: #0f172a;
        box-shadow: 0 0 0 3px rgba(15, 23, 42, 0.08);
    }

    .dash-header-bar {
        background: transparent;
        border-bottom: 1px solid rgba(15, 23, 42, 0.06);
        padding: 1.1rem 1.35rem;
    }

    .dash-table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e2e8f0;
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
    }

    .dash-table tbody td {
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
        border-color: #f1f5f9;
        font-size: 0.88rem;
    }

    .alert-item-modern {
        border: 0 !important;
        border-bottom: 1px solid #f1f5f9 !important;
        padding: 0.9rem 1.35rem !important;
        transition: background-color 0.15s ease;
    }

    .alert-item-modern:last-child {
        border-bottom: 0 !important;
    }

    .alert-item-modern:hover {
        background-color: #f8fafc;
    }

    .chart-wrapper {
        position: relative;
        height: 250px;
    }

    .alert-scroll-box {
        max-height: 360px;
        overflow-y: auto;
    }

    .alert-scroll-box::-webkit-scrollbar {
        width: 5px;
    }

    .alert-scroll-box::-webkit-scrollbar-thumb {
        background-color: rgba(100, 116, 139, 0.25);
        border-radius: 999px;
    }

    .alert-scroll-box::-webkit-scrollbar-track {
        background-color: transparent;
    }
</style>

@if(Auth::user()->role == '2' && Auth::user()->tenants && !Auth::user()->tenants->status)
    <div class="alert alert-warning d-flex align-items-center justify-content-between rounded-4 border-0 shadow-sm mb-3" role="alert">
        <div>
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <strong>Perhatian:</strong> Status apotek Anda saat ini sedang <b>Nonaktif</b>. Staf/Admin tidak dapat mengakses sistem sampai Anda mengaktifkannya kembali.
        </div>
        <a href="{{ route('backend.profile') }}" class="btn btn-sm btn-dark rounded-3 px-3">Kelola Status</a>
    </div>
@endif

<div class="sobat-dashboard">
    {{-- TOP HEADER & FILTER --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0f172a; letter-spacing: -0.02em;">{{ $judul }}</h3>
            <div id="dateRangeDisplay" class="text-muted small fw-medium"></div>
        </div>

        <div style="min-width: 210px;">
            <select id="days" class="form-select dash-select" onchange="loadDashboard()">
                <option value="1">Hari Ini</option>
                <option value="7">7 Hari</option>
                <option value="30" selected>30 Hari</option>
                <option value="90">3 Bulan</option>
                <option value="180">6 Bulan</option>
                <option value="365">1 Tahun</option>
            </select>
        </div>
    </div>

    {{-- 4 STAT CARDS (Gaya Bersih dengan Ikon di Kanan) --}}
    <div class="row g-3 mb-4">
        {{-- Total Obat --}}
        <div class="col-sm-6 col-xl-3">
            <div class="dash-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label">Total Obat</div>
                        <div id="totalObat" class="stat-value">0</div>
                    </div>
                    <div class="stat-icon-box icon-dark">
                        <i class="bi bi-capsule"></i>
                    </div>
                </div>
                <div class="pt-3 mt-3 border-top border-light small text-muted">
                    Katalog obat terdaftar
                </div>
            </div>
        </div>

        {{-- Fast Moving --}}
        <div class="col-sm-6 col-xl-3">
            <div class="dash-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label">Fast Moving</div>
                        <div id="fastMoving" class="stat-value">0</div>
                    </div>
                    <div class="stat-icon-box icon-emerald">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                </div>
                <div class="pt-3 mt-3 border-top border-light small text-muted">
                    Perputaran permintaan tinggi
                </div>
            </div>
        </div>

        {{-- Stok Kritis --}}
        <div class="col-sm-6 col-xl-3">
            <div class="dash-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label">Stok Kritis</div>
                        <div id="stokKritis" class="stat-value">0</div>
                    </div>
                    <div class="stat-icon-box icon-rose">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
                <div class="pt-3 mt-3 border-top border-light small text-muted">
                    Perlu perhatian restock
                </div>
            </div>
        </div>

        {{-- Volume Terjual --}}
        <div class="col-sm-6 col-xl-3">
            <div class="dash-card p-3 h-100 d-flex flex-column justify-content-between">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="stat-label">Volume Terjual</div>
                        <div id="totalSales" class="stat-value-sm">0 Pcs</div>
                    </div>
                    <div class="stat-icon-box icon-amber">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
                <div class="pt-3 mt-3 border-top border-light small text-muted">
                    Akumulasi unit terjual
                </div>
            </div>
        </div>
    </div>

    {{-- CHARTS ROW --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="dash-card-static h-100">
                <div class="dash-header-bar">
                    <div class="fw-bold" style="color: #0f172a;">Tren Penjualan (Volume)</div>
                    <div class="small text-muted">Pergerakan volume transaksi per periode</div>
                </div>
                <div class="p-3">
                    <div class="chart-wrapper">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dash-card-static h-100">
                <div class="dash-header-bar">
                    <div class="fw-bold" style="color: #0f172a;">Top Intensitas Permintaan</div>
                    <div class="small text-muted">Peringkat intensitas obat berdasarkan kriteria</div>
                </div>
                <div class="p-3">
                    <div class="chart-wrapper">
                        <canvas id="c4Chart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABLE & ALERT ROW --}}
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="dash-card-static h-100 overflow-hidden">
                <div class="dash-header-bar d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <div class="fw-bold" style="color: #0f172a;">
                            <i class="bi bi-award text-primary me-1"></i> Top Prioritas Restock (SAW)
                        </div>
                        <div class="small text-muted">Urutan rekomendasi pengadaan berdasarkan skor SAW</div>
                    </div>

                    {{-- <button onclick="refreshDashboard()" class="btn btn-dark btn-sm rounded-3 px-3 py-2" id="refreshBtn">
                        <i class="bi bi-arrow-repeat me-1" id="refreshIcon"></i>
                        <span id="btnText">Hitung Ulang</span>
                    </button> --}}
                </div>

                <div class="table-responsive">
                    <table class="table dash-table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 56px;">#</th>
                                <th>Nama Obat</th>
                                <th>Status Prioritas</th>
                                <th class="text-center">Stok / Max</th>
                                <th class="text-end pe-3">Skor SAW</th>
                            </tr>
                        </thead>
                        <tbody id="tableRestock"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="dash-card-static overflow-hidden">
                <div class="dash-header-bar">
                    <div class="fw-bold text-danger">
                        <i class="bi bi-exclamation-octagon-fill me-1"></i> Alert Stok Kritis
                    </div>
                    <div class="small text-muted">Daftar obat dengan sisa stok rendah</div>
                </div>
                <div class="list-group list-group-flush alert-scroll-box" id="alertStok"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let salesChart, c4Chart, sawChart, priorityChart;

    async function loadDashboard() {
        try {
            const days = document.getElementById('days').value;
            const response = await fetch("{{ route('backend.data') }}?days=" + days);
            const data = await response.json();

            // Tampilkan rentang tanggal yang dikirim dari Controller
            const dateRangeSpan = document.getElementById('dateRangeDisplay');
            dateRangeSpan.innerHTML = `
                <i class="bi bi-calendar-event me-1"></i>
                Periode: ${data.start_date} ${data.start_date !== data.end_date ? ' s/d ' + data.end_date : ''}
            `;

            // 2. Update Stats
            document.getElementById('totalObat').innerText = data.total_obat;
            document.getElementById('fastMoving').innerText = data.fast_moving;
            document.getElementById('stokKritis').innerText = data.stok_kritis;
            document.getElementById('totalSales').innerText = data.total_sales;

            // 3. Update Tabel Restock
            let restock = '';
            data.top_restock.forEach((item, index) => {
                const formattedScore = parseFloat(item.nilai_saw).toFixed(3);
                const badgeClass = item.status === 'Prioritas Sedang'
                    ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
                    : `bg-${item.color.split(' ')[0]}-subtle text-${item.color.split(' ')[0]}-emphasis`;

                restock += `<tr>
                    <td class="text-center"><span class="badge bg-light text-dark border rounded-pill px-2">${index + 1}</span></td>
                    <td class="fw-semibold text-dark">${item.nama_obat}</td>
                    <td>
                        <span class="badge ${badgeClass} rounded-pill px-3 py-1 fw-semibold">
                            ${item.status}
                        </span>
                    </td>
                    <td class="text-center text-muted fw-medium">${item.stok} / ${item.stok_maksimal}</td>
                    <td class="text-end pe-3 font-monospace fw-bold text-primary">${formattedScore}</td>
                </tr>`;
            });
            document.getElementById('tableRestock').innerHTML = restock;

            // 4. Update Alert Stok
            let kritis = '';
            if (data.alert_stok.length > 0) {
                data.alert_stok.forEach(item => {
                    kritis += `
                        <div class="list-group-item alert-item-modern d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold text-dark">${item.nama_obat}</div>
                                <small class="text-muted">Stok saat ini: <strong>${item.stok}</strong></small>
                            </div>
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">Kritis</span>
                        </div>
                    `;
                });
            } else {
                kritis = `<div class="p-4 text-center text-muted">
                    <i class="bi bi-check-circle fs-3 text-success"></i>
                    <p class="mt-2 mb-0 small">Semua stok aman!</p>
                </div>`;
            }
            document.getElementById('alertStok').innerHTML = kritis;

            // 5. Update Charts
            updateCharts(data);

        } catch (error) {
            console.error("Error loading dashboard:", error);
        }
    }

    function updateCharts(data) {
        // Hancurkan chart lama agar tidak tumpang tindih
        const charts = [salesChart, c4Chart, sawChart, priorityChart];
        charts.forEach(c => { if(c) c.destroy(); });

        // Sales Chart
        if (salesChart) salesChart.destroy();
        salesChart = new Chart(document.getElementById('salesChart'), {
            type: 'line',
            data: {
                labels: data.sales_labels,
                datasets: [{
                    label: 'Volume Penjualan',
                    data: data.sales_values,
                    borderColor: '#0f172a',
                    backgroundColor: 'rgba(15, 23, 42, 0.08)',
                    borderWidth: 2.5,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 5,
                    pointBackgroundColor: '#0f172a',
                    pointHoverRadius: 7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#64748b' }
                    },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            precision: 0,
                            color: '#64748b'
                        }
                    }
                },
                plugins: {
                    legend: { display: true }
                }
            }
        });

        // Bar Chart C4 (Top Intensitas)
        if(c4Chart) c4Chart.destroy();
        c4Chart = new Chart(document.getElementById('c4Chart'), {
            type: 'bar',
            data: {
                labels: data.c4_labels,
                datasets: [{
                    label: 'Intensitas',
                    data: data.c4_values,
                    backgroundColor: data.c4_colors,
                    borderRadius: 6,
                    barThickness: 14
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                scales: {
                    x: {
                        grid: { color: '#f1f5f9' },
                        ticks: { color: '#64748b' }
                    },
                    y: {
                        grid: { display: false },
                        ticks: { color: '#334155', font: { size: 11 } }
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        labels: {
                            usePointStyle: true,
                            pointStyle: 'rectRounded',
                            generateLabels: function(chart) {
                                return [
                                    { text: 'Sangat Tinggi', fillStyle: '#e74a3b', strokeStyle: '#e74a3b' },
                                    { text: 'Tinggi', fillStyle: '#fd7e14', strokeStyle: '#fd7e14' },
                                    { text: 'Sedang', fillStyle: '#f6c23e', strokeStyle: '#f6c23e' },
                                    { text: 'Rendah', fillStyle: '#1cc88a', strokeStyle: '#1cc88a' }
                                ];
                            }
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let val = context.raw;
                                let cat = data.c4_categories[context.dataIndex];
                                return `Intensitas: ${val} (${cat})`;
                            }
                        }
                    }
                }
            }
        });
    }

    async function refreshDashboard() {
        const btn = document.getElementById('refreshBtn');
        const icon = document.getElementById('refreshIcon');

        // 1. Berikan feedback loading
        btn.disabled = true;
        icon.classList.add('bi-spin');

        const btnText = document.getElementById('btnText');
        if(btnText) btnText.innerText = " Menghitung...";

        try {
            const response = await fetch("{{ route('backend.analysis.process') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ days: document.getElementById('days').value })
            });

            if (!response.ok) throw new Error("Gagal melakukan kalkulasi");

            await loadDashboard();

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Data SAW diperbarui.',
                timer: 1500,
                showConfirmButton: false
            });

        } catch (error) {
            console.error("Error:", error);
            Swal.fire({ icon: 'error', title: 'Oops...', text: 'Gagal kalkulasi.' });
        } finally {
            // 4. Reset tombol dengan aman
            btn.disabled = false;
            icon.classList.remove('bi-spin');
            if(btnText) btnText.innerText = " Hitung Ulang";
        }
    }

    document.addEventListener('DOMContentLoaded', loadDashboard);
</script>
@endsection