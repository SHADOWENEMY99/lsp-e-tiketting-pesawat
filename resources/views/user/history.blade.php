<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Riwayat Pemesanan - E-Ticket</title>
    
    <!-- Font Awesome 6 (Free Icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4fa 0%, #e2e8f2 100%);
            min-height: 100vh;
            padding: 32px 20px;
        }

        /* Container utama */
        .history-container {
            max-width: 1100px;
            margin: 0 auto;
        }

        /* Header card */
        .history-header {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafd 100%);
            border-radius: 28px;
            padding: 28px 32px;
            margin-bottom: 32px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.04), 0 1px 3px rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(255,255,255,0.6);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .title-section h2 {
            font-size: 1.7rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e3c72, #2b5797);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            margin-bottom: 6px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .title-section p {
            color: #5b6e8c;
            font-size: 0.85rem;
            margin-top: 4px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: white;
            padding: 10px 22px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.85rem;
            color: #1e293b;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .back-link i {
            color: #2c5f8a;
        }

        .back-link:hover {
            background: #f1f5f9;
            transform: translateY(-2px);
            border-color: #cbd5e1;
        }

        /* Statistik ringkasan */
        .stats-summary {
            display: flex;
            gap: 20px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 18px 24px;
            flex: 1;
            min-width: 160px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            border: 1px solid #edf2f7;
        }

        .stat-card i {
            font-size: 2rem;
            color: #2c5f8a;
        }

        .stat-info h4 {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #7c8ea0;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }

        .stat-info .number {
            font-size: 1.6rem;
            font-weight: 800;
            color: #1e4663;
        }

        .stat-info .sub {
            font-size: 0.7rem;
            color: #6c86a3;
        }

        /* Tabel modern */
        .table-wrapper {
            background: white;
            border-radius: 24px;
            overflow-x: auto;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
            border: 1px solid #ecf3f9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            min-width: 680px;
        }

        th {
            text-align: left;
            padding: 16px 18px;
            background-color: #fafcff;
            font-weight: 600;
            color: #1e4663;
            border-bottom: 1.5px solid #e9f0f5;
            font-size: 0.8rem;
            letter-spacing: 0.3px;
        }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid #f0f5fa;
            vertical-align: middle;
            color: #1f2e45;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #fafdff;
        }

        /* Status badge */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-success {
            background: #e0f2e9;
            color: #0c6b4b;
        }

        .status-pending {
            background: #fff0db;
            color: #b45309;
        }

        .status-canceled {
            background: #ffe5e5;
            color: #b91c1c;
        }

        .status-processing {
            background: #e0e7ff;
            color: #3730a3;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 60px 24px;
            background: white;
            border-radius: 24px;
            color: #6c7a91;
        }

        .empty-state i {
            font-size: 3rem;
            color: #cbd5e1;
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 0.95rem;
        }

        .empty-state .empty-link {
            display: inline-block;
            margin-top: 16px;
            color: #2c5f8a;
            text-decoration: none;
            font-weight: 600;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 20px;
            gap: 12px;
            padding: 18px 0;
            color: #475569;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            padding: 10px 14px;
            border-radius: 12px;
            border: 1px solid #d1d5db;
            background: white;
            color: #334155;
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .pagination a:hover {
            border-color: #94a3b8;
            background: #f8fafc;
        }

        .pagination .active-page {
            background: #2c5f8a;
            color: white;
            border-color: #2c5f8a;
        }

        .pagination .disabled {
            background: #f8fafc;
            color: #94a3b8;
            cursor: default;
        }

        hr {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .history-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
                padding: 22px;
            }
            .stats-summary {
                flex-direction: column;
            }
            .stat-card {
                min-width: auto;
            }
        }
    </style>
</head>
<body>
<div class="history-container">
    
    <!-- Header -->
    <div class="history-header">
        <div class="title-section">
            <h2>
                <i class="fas fa-history"></i> 
                Riwayat Pemesanan Tiket
            </h2>
            <p><i class="fas fa-info-circle"></i> Semua tiket yang pernah Anda pesan</p>
        </div>
        <a href="/dashboard" class="back-link">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    @if ($orders->isEmpty())
        <!-- Empty state -->
        <div class="empty-state">
            <i class="fas fa-ticket-alt"></i>
            <p>Anda belum memiliki riwayat pemesanan.</p>
            <a href="/dashboard" class="empty-link">
                <i class="fas fa-plane-departure"></i> Lihat Jadwal Tersedia
            </a>
        </div>
    @else
        <!-- Statistik ringkasan (menambah wawasan user) -->
        @php
            $totalSpent = $stats->sum('total_price');
            $totalTickets = $stats->sum('total_seats');
            $completedOrders = $stats->where('status', 'success')->count();
        @endphp
        <div class="stats-summary">
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <div class="stat-info">
                    <h4>Total Belanja</h4>
                    <div class="number">Rp {{ number_format($totalSpent) }}</div>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-ticket-alt"></i>
                <div class="stat-info">
                    <h4>Total Tiket</h4>
                    <div class="number">{{ $totalTickets }}</div>
                    <div class="sub">kursi terpesan</div>
                </div>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <div class="stat-info">
                    <h4>Pemesanan Selesai</h4>
                    <div class="number">{{ $completedOrders }}</div>
                    <div class="sub">dari {{ $orders->count() }} pesanan</div>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th><i class="fas fa-plane"></i> Pesawat</th>
                        <th><i class="fas fa-route"></i> Rute</th>
                        <th><i class="fas fa-chair"></i> Kursi</th>
                        <th><i class="fas fa-tag"></i> Total Harga</th>
                        <th><i class="fas fa-info-circle"></i> Status</th>
                        <th><i class="far fa-calendar-alt"></i> Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->schedule->plane_name }}</strong>
                            </td>
                            <td>
                                <i class="fas fa-map-marker-alt" style="color:#e67e22; font-size:0.7rem;"></i> 
                                {{ $item->schedule->origin }} 
                                <i class="fas fa-long-arrow-alt-right" style="margin:0 4px; color:#94a3b8;"></i> 
                                <i class="fas fa-flag-checkered" style="color:#e67e22; font-size:0.7rem;"></i>
                                {{ $item->schedule->destination }}
                            </td>
                            <td>
                                <i class="fas fa-user"></i> {{ $item->total_seats }} kursi
                            </td>
                            <td>
                                <span style="font-weight: 700; color:#1e4663;">Rp {{ number_format($item->total_price) }}</span>
                            </td>
                            <td>
                                @php
                                    $statusClass = 'status-';
                                    $statusIcon = '';
                                    switch(strtolower($item->status)) {
                                        case 'success':
                                            $statusClass .= 'success';
                                            $statusIcon = '<i class="fas fa-check-circle"></i> ';
                                            break;
                                        case 'pending':
                                            $statusClass .= 'pending';
                                            $statusIcon = '<i class="fas fa-clock"></i> ';
                                            break;
                                        case 'canceled':
                                            $statusClass .= 'canceled';
                                            $statusIcon = '<i class="fas fa-times-circle"></i> ';
                                            break;
                                        default:
                                            $statusClass .= 'processing';
                                            $statusIcon = '<i class="fas fa-spinner"></i> ';
                                    }
                                @endphp
                                <span class="status-badge {{ $statusClass }}">
                                    {!! $statusIcon !!} {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <i class="far fa-calendar-alt"></i> {{ $item->created_at->format('d M Y') }}
                                <span style="font-size:0.7rem; color:#94a3b8; display:block;">
                                    {{ $item->created_at->format('H:i') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            <span>Halaman {{ $orders->currentPage() }} dari {{ $orders->lastPage() }} | Total {{ $orders->total() }} pesanan</span>
            <div class="pagination">
                @if ($orders->onFirstPage())
                    <span class="disabled">&laquo; Sebelumnya</span>
                @else
                    <a href="{{ $orders->previousPageUrl() }}">&laquo; Sebelumnya</a>
                @endif

                @for ($page = 1; $page <= $orders->lastPage(); $page++)
                    @if ($page == $orders->currentPage())
                        <span class="active-page">{{ $page }}</span>
                    @else
                        <a href="{{ $orders->url($page) }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($orders->hasMorePages())
                    <a href="{{ $orders->nextPageUrl() }}">Berikutnya &raquo;</a>
                @else
                    <span class="disabled">Berikutnya &raquo;</span>
                @endif
            </div>
        </div>
    @endif
</div>
</body>
</html>