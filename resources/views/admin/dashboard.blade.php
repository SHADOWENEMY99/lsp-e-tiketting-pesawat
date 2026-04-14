<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Dashboard Admin - Manajemen E-Ticket</title>
    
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
            background: #f0f2f8;
            padding: 32px 24px;
            color: #1e293b;
        }

        /* Container utama lebih luas dan nyaman */
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Header dengan efek glassmorphism ringan */
        .dashboard-header {
            background: #ffffff;
            border-radius: 28px;
            padding: 24px 32px;
            margin-bottom: 32px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.02), 0 2px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(255,255,255,0.5);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
        }

        .title-section h2 {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, #1e3c72, #2b4e8c);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
            margin-bottom: 6px;
        }

        .title-section p {
            font-size: 0.9rem;
            color: #5b6e8c;
            margin-top: 4px;
        }

        /* Navigasi modern dengan tombul */
        .nav-actions {
            display: flex;
            gap: 16px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 22px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.2s ease;
            background-color: #f1f5f9;
            color: #1e293b;
            border: 1px solid #e2e8f0;
        }

        .btn-primary {
            background: #2c5f8a;
            color: white;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .btn-primary i {
            color: white;
        }

        .btn-primary:hover {
            background: #1f4a6e;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(44, 95, 138, 0.2);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid #cbd5e1;
        }

        .btn-outline:hover {
            background: #fee2e2;
            border-color: #f87171;
            color: #b91c1c;
        }

        .btn-outline i {
            color: #b91c1c;
        }

        /* Kartu statistik sederhana (opsional, memberikan kesan modern tanpa menghilangkan fitur) */
        .stats-row {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-bottom: 36px;
        }

        .stat-card {
            background: white;
            border-radius: 24px;
            padding: 18px 24px;
            flex: 1 1 200px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.03);
            border: 1px solid #eef2f6;
            transition: 0.2s;
        }

        .stat-card h4 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #5b6e8c;
            margin-bottom: 12px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 800;
            color: #0f3b5c;
        }

        /* Section judul */
        .section-title {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            flex-wrap: wrap;
            margin: 32px 0 20px 0;
        }

        .section-title h3 {
            font-size: 1.5rem;
            font-weight: 600;
            color: #0f2b3d;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title h3 i {
            color: #2c5f8a;
            font-size: 1.5rem;
        }

        /* Tabel modern dengan card effect */
        .table-wrapper {
            background: white;
            border-radius: 24px;
            overflow-x: auto;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
            border: 1px solid #edf2f7;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
            min-width: 680px;
        }

        th {
            text-align: left;
            padding: 16px 16px;
            background-color: #f8fafc;
            font-weight: 600;
            color: #1e4663;
            border-bottom: 1px solid #e2edf7;
            font-size: 0.85rem;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #f0f4fa;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background-color: #fafcff;
        }

        /* Badge status modern */
        .status-badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
            background: #e6f7ec;
            color: #15803d;
        }

        .status-badge.pending {
            background: #fff3e3;
            color: #b45309;
        }

        .status-badge.canceled {
            background: #ffe9e9;
            color: #b91c1c;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-top: 18px;
            padding: 16px 0;
            color: #475569;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .pagination a,
        .pagination span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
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

        /* Action links modern */
        .action-links {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .action-link {
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 8px;
            border-radius: 20px;
            transition: 0.2s;
        }

        .edit-link {
            color: #2c6e9e;
            background: #eef4ff;
        }

        .edit-link:hover {
            background: #d9e9ff;
            transform: translateY(-1px);
        }

        .delete-link {
            color: #b91c1c;
            background: #fff0f0;
        }

        .delete-link:hover {
            background: #ffe0e0;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            background: #fefefe;
            border-radius: 32px;
            color: #6c7a91;
            font-size: 0.95rem;
        }

        hr {
            display: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding: 16px;
            }
            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 18px;
                padding: 20px;
            }
            .section-title h3 {
                font-size: 1.3rem;
            }
            .btn {
                padding: 7px 16px;
            }
        }

        /* Footer garis halus */
        .footer-note {
            margin-top: 40px;
            text-align: center;
            font-size: 0.75rem;
            color: #8596ad;
            border-top: 1px solid #e2edf2;
            padding-top: 24px;
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    
    <!-- Header redesain dengan navigasi dan ikon -->
    <div class="dashboard-header">
        <div class="title-section">
            <h2><i class="fas fa-plane-departure" style="color: #2c5f8a; margin-right: 8px;"></i> Admin E-Ticket Dashboard</h2>
            <p>Kelola jadwal pesawat & pantau transaksi secara real-time</p>
        </div>
        <div class="nav-actions">
            <a href="/admin/schedules/create" class="btn btn-primary">
                <i class="fas fa-plus-circle"></i> Tambah Jadwal Baru
            </a>
            <a href="/logout" class="btn btn-outline">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>

    <!-- Statistik Dinamis (informasi ringkasan berdasarkan data dari controller) 
         Tidak menghilangkan fitur, hanya menambah insight visual -->
    <div class="stats-row">
        <div class="stat-card">
            <h4><i class="fas fa-calendar-alt"></i> Total Jadwal</h4>
            <div class="stat-number">{{ $schedules->count() }}</div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-ticket-alt"></i> Total Transaksi</h4>
            <div class="stat-number">{{ $bookingCount }}</div>
        </div>
        <div class="stat-card">
            <h4><i class="fas fa-check-circle"></i> Transaksi Selesai</h4>
            <div class="stat-number">
                {{ $completedBookings }}
            </div>
        </div>
       
    </div>

    <!-- Daftar Jadwal Pesawat - full fitur: edit, hapus, dan data asli -->
    <div class="section-title">
        <h3><i class="fas fa-folder-open"></i> Daftar Jadwal Pesawat</h3>
        <small style="color:#6c86a3;"><i class="fas fa-info-circle"></i> Total stok & harga terbaru</small>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Pesawat</th>
                    <th>Rute</th>
                    <th>Keberangkatan</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $s)
                <tr>
                    <td><strong>{{ $s->plane_name }}</strong></td>
                    <td>{{ $s->origin }} <i class="fas fa-arrow-right" style="font-size: 0.7rem; margin:0 4px;"></i> {{ $s->destination }}</td>
                    <td>{{ $s->departure }}</td>
                    <td>Rp {{ number_format($s->price) }}</td>
                    <td>{{ $s->stock }}</td>
                    <td class="action-links">
                        <a href="/admin/schedules/edit/{{ $s->id }}" class="action-link edit-link">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="/admin/schedules/delete/{{ $s->id }}" class="action-link delete-link" 
                           onclick="return confirm('Yakin ingin menghapus jadwal ini? Tindakan permanen.')">
                            <i class="fas fa-trash-alt"></i> Hapus
                        </a>
                    </td>
                </tr>
                @endforeach
                @if ($schedules->isEmpty())
                <tr>
                    <td colspan="6" class="empty-state" style="text-align:center;">Belum ada jadwal pesawat. <a href="/admin/schedules/create">Buat jadwal baru</a></td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!-- Pesanan Menunggu Konfirmasi - PRIORITAS TINGGI -->
    <div class="section-title" style="margin-top: 48px;">
        <h3 style="color: #d97706;"><i class="fas fa-exclamation-circle"></i> ⚠️ Pesanan Menunggu Konfirmasi</h3>
        @if($pendingBookings->count() > 0)
            <span style="background: #fed7aa; color: #92400e; padding: 4px 12px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;">
                {{ $pendingBookings->count() }} pesanan pending
            </span>
        @endif
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Rute Pesawat</th>
                    <th>Jumlah Kursi</th>
                    <th>Total Harga</th>
                    <th>Tanggal Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendingBookings as $index => $booking)
                <tr style="background: #fffbeb; border-left: 4px solid #f59e0b;">
                    <td><strong>{{ $index + 1 }}</strong></td>
                    <td>
                        <i class="fas fa-user-circle"></i> 
                        <strong>{{ $booking->user->name ?? 'Tidak diketahui' }}</strong><br>
                        <small style="color: #6b7280;">{{ $booking->user->email ?? '-' }}</small>
                    </td>
                    <td>
                        <strong>{{ $booking->schedule->origin ?? '-' }} → {{ $booking->schedule->destination ?? '-' }}</strong><br>
                        <small style="color: #6b7280;">{{ $booking->schedule->departure ? \Carbon\Carbon::parse($booking->schedule->departure)->format('d/m/Y H:i') : '-' }}</small>
                    </td>
                    <td><strong>{{ $booking->total_seats }}</strong> kursi</td>
                    <td style="font-weight: 700; color: #059669;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    <td>{{ $booking->created_at ? $booking->created_at->format('d/m/Y H:i') : '-' }}</td>
                    <td>
                        <div class="action-links">
                            <button onclick="showConfirmModal({{ $booking->id }}, '{{ $booking->user->name }}', {{ $booking->total_price }})" 
                                    class="action-link" style="background: #dcfce7; color: #166534; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600;">
                                <i class="fas fa-check"></i> Konfirmasi
                            </button>
                            <button onclick="showRejectModal({{ $booking->id }}, '{{ $booking->user->name }}')" 
                                    class="action-link" style="background: #fee2e2; color: #b91c1c; border: none; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-weight: 600;">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="empty-state" style="text-align:center; background: #f0fdf4;">
                        <i class="fas fa-check-circle" style="font-size: 1.5rem; color: #16a34a;"></i><br>
                        <strong style="color: #166534;">Semua pesanan sudah dikonfirmasi!</strong>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Riwayat Transaksi dengan status visual dan semua fitur yang ada -->
    <div class="section-title" style="margin-top: 48px;">
        <h3><i class="fas fa-receipt"></i> Riwayat Transaksi</h3>
        <small><i class="fas fa-clock"></i> Berdasarkan waktu terbaru</small>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID Transaksi</th>
                    <th>Nama Pemesan</th>
                    <th>Pesawat</th>
                    <th>Jumlah Kursi</th>
                    <th>Total Bayar</th>
                    <th>Status</th>
                    <th>Waktu Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($bookings as $b)
                <tr>
                    <td>#{{ $b->id }}</td>
                    <td><i class="fas fa-user-circle"></i> {{ $b->user->name ?? 'Tidak diketahui' }}</td>
                    <td>{{ $b->schedule->plane_name ?? '—' }}</td>
                    <td>{{ $b->total_seats }}</td>
                    <td>Rp {{ number_format($b->total_price) }}</td>
                    <td>
                        @php
                            $statusClass = '';
                            if(strtolower($b->status) == 'success') $statusClass = '';
                            elseif(strtolower($b->status) == 'pending') $statusClass = 'pending';
                            elseif(strtolower($b->status) == 'canceled') $statusClass = 'canceled';
                        @endphp
                        <span class="status-badge {{ $statusClass }}">
                            @if(strtolower($b->status) == 'success') <i class="fas fa-check-circle"></i> @endif
                            {{ ucfirst($b->status) }}
                        </span>
                    </td>
                    <td>{{ $b->created_at ? $b->created_at->format('d/m/Y H:i') : '-' }}</td>
                </tr>
                @endforeach
                @if ($bookings->isEmpty())
                <tr>
                    <td colspan="7" class="empty-state" style="text-align:center;">Belum ada transaksi yang tercatat.</td>
                </tr>
                @endif
            </tbody>
        </table>
        <div class="pagination-wrapper">
            <span>Halaman {{ $bookings->currentPage() }} dari {{ $bookings->lastPage() }} | Total {{ $bookings->total() }} transaksi</span>
            <div class="pagination">
                @if ($bookings->onFirstPage())
                    <span class="disabled">&laquo; Sebelumnya</span>
                @else
                    <a href="{{ $bookings->previousPageUrl() }}">&laquo; Sebelumnya</a>
                @endif

                @for ($page = 1; $page <= $bookings->lastPage(); $page++)
                    @if ($page == $bookings->currentPage())
                        <span class="active-page">{{ $page }}</span>
                    @else
                        <a href="{{ $bookings->url($page) }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($bookings->hasMorePages())
                    <a href="{{ $bookings->nextPageUrl() }}">Berikutnya &raquo;</a>
                @else
                    <span class="disabled">Berikutnya &raquo;</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Menampilkan pesan jika kedua data kosong (tetap sesuai fitur awal) -->
    @if ($schedules->isEmpty() && $bookings->isEmpty())
        <div class="empty-state" style="margin-top: 24px;">
            <i class="fas fa-database" style="font-size: 2rem; opacity:0.5;"></i>
            <p>Belum ada data untuk ditampilkan. Mulai tambahkan jadwal pesawat.</p>
        </div>
    @endif

    <div class="footer-note">
        <i class="fas fa-shield-alt"></i> Panel Admin • Semua transaksi dan jadwal terenkripsi
    </div>
</div>

<!-- Modal Konfirmasi Pesanan -->
<div id="confirmModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 16px; padding: 32px; max-width: 500px; width: 90%; box-shadow: 0 20px 25px rgba(0,0,0,0.15);">
        <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 16px; color: #1e293b;">
            <i class="fas fa-check-circle" style="color: #10b981;"></i> Konfirmasi Pesanan
        </h3>
        <p style="margin-bottom: 20px; color: #475569; line-height: 1.6;">
            Apakah Anda yakin ingin mengonfirmasi pesanan ini? Status akan diubah menjadi <strong>Confirmed</strong>.
        </p>
        <div id="confirmDetails" style="background: #f8fafc; padding: 16px; border-radius: 8px; margin-bottom: 24px; font-size: 0.95rem;">
            <!-- Details akan diisi oleh JavaScript -->
        </div>
        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <button onclick="closeConfirmModal()" style="background: #f1f5f9; border: 1px solid #cbd5e1; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                Batal
            </button>
            <form id="confirmForm" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: #10b981; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-check"></i> Konfirmasi Pesanan
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tolak Pesanan -->
<div id="rejectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: white; border-radius: 16px; padding: 32px; max-width: 500px; width: 90%; box-shadow: 0 20px 25px rgba(0,0,0,0.15);">
        <h3 style="font-size: 1.3rem; font-weight: 700; margin-bottom: 16px; color: #1e293b;">
            <i class="fas fa-exclamation-circle" style="color: #ef4444;"></i> Tolak Pesanan
        </h3>
        <p style="margin-bottom: 20px; color: #475569; line-height: 1.6;">
            Apakah Anda yakin ingin menolak pesanan ini? Stok akan dikembalikan secara otomatis.
        </p>
        <div id="rejectDetails" style="background: #fef2f2; padding: 16px; border-radius: 8px; margin-bottom: 24px; font-size: 0.95rem; border-left: 4px solid #ef4444;">
            <!-- Details akan diisi oleh JavaScript -->
        </div>
        <div style="display: flex; gap: 12px; justify-content: flex-end;">
            <button onclick="closeRejectModal()" style="background: #f1f5f9; border: 1px solid #cbd5e1; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                Batal
            </button>
            <form id="rejectForm" method="POST" style="display: inline;">
                @csrf
                <button type="submit" style="background: #ef4444; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600;">
                    <i class="fas fa-times"></i> Tolak Pesanan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function formatRupiah(value) {
        return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    function showConfirmModal(bookingId, userName, totalPrice) {
        document.getElementById('confirmDetails').innerHTML =
            '<p><strong>Nama User:</strong> ' + userName + '</p>' +
            '<p><strong>Total Pembayaran:</strong> Rp ' + formatRupiah(totalPrice) + '</p>';
        document.getElementById('confirmForm').action = '/admin/bookings/confirm/' + bookingId;
        document.getElementById('confirmModal').style.display = 'flex';
    }

    function closeConfirmModal() {
        document.getElementById('confirmModal').style.display = 'none';
    }

    function showRejectModal(bookingId, userName) {
        document.getElementById('rejectDetails').innerHTML =
            '<p><strong>Nama User:</strong> ' + userName + '</p>' +
            '<p style="color: #dc2626;"><i class="fas fa-info-circle"></i> <strong>Stok akan dikembalikan otomatis</strong></p>';
        document.getElementById('rejectForm').action = '/admin/bookings/reject/' + bookingId;
        document.getElementById('rejectModal').style.display = 'flex';
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        let confirmModal = document.getElementById('confirmModal');
        let rejectModal = document.getElementById('rejectModal');
        
        if (event.target === confirmModal) {
            closeConfirmModal();
        }
        if (event.target === rejectModal) {
            closeRejectModal();
        }
    }
</script>
</body>
</html>