<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan - Admin</title>
    
    <!-- Font Awesome 6 -->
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            background: white;
            border-radius: 16px;
            padding: 24px 32px;
            margin-bottom: 32px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 1.8rem;
            font-weight: 700;
        }

        .back-btn {
            background: #f1f5f9;
            border: none;
            padding: 10px 16px;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            color: #475569;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* Alert Messages */
        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 24px;
            border-left: 4px solid;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: #f0fdf4;
            border-color: #22c55e;
            color: #166534;
        }

        .alert-error {
            background: #fef2f2;
            border-color: #ef4444;
            color: #991b1b;
        }

        /* Table Wrapper */
        .table-wrapper {
            background: white;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table-header {
            background: #f8fafc;
            padding: 20px 32px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h2 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
        }

        .filter-section {
            display: flex;
            gap: 12px;
        }

        .filter-btn {
            background: white;
            border: 1px solid #cbd5e1;
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: #0f172a;
            color: white;
            border-color: #0f172a;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        th {
            padding: 16px 32px;
            text-align: left;
            font-weight: 600;
            font-size: 0.9rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 16px 32px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.95rem;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* Status Badge */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-confirmed {
            background: #d1fae5;
            color: #065f46;
        }

        .badge-rejected {
            background: #fee2e2;
            color: #991b1b;
        }

        /* Action Buttons */
        .action-btns {
            display: flex;
            gap: 8px;
        }

        .btn {
            background: white;
            border: 1px solid #cbd5e1;
            padding: 8px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-confirm {
            background: #10b981;
            color: white;
            border-color: #10b981;
        }

        .btn-confirm:hover {
            background: #059669;
            border-color: #059669;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
            border-color: #ef4444;
        }

        .btn-reject:hover {
            background: #dc2626;
            border-color: #dc2626;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 32px;
            color: #94a3b8;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 16px;
            opacity: 0.5;
        }

        .empty-state p {
            font-size: 1.05rem;
            margin-bottom: 8px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 16px;
            padding: 32px;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 25px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: #1e293b;
        }

        .modal-body {
            margin-bottom: 24px;
            color: #475569;
            line-height: 1.6;
        }

        .modal-details {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .modal-details p {
            margin: 8px 0;
            display: flex;
            justify-content: space-between;
        }

        .modal-details strong {
            color: #1e293b;
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        .modal-footer button {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .modal-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .modal-cancel:hover {
            background: #e2e8f0;
        }

        .modal-confirm-btn {
            background: #10b981;
            color: white;
        }

        .modal-confirm-btn:hover {
            background: #059669;
        }

        .modal-reject-btn {
            background: #ef4444;
            color: white;
        }

        .modal-reject-btn:hover {
            background: #dc2626;
        }

        /* Responsive */
        @media (max-width: 768px) {
            th, td {
                padding: 12px 16px;
            }

            .header {
                flex-direction: column;
                gap: 12px;
            }

            table {
                font-size: 0.85rem;
            }

            .action-btns {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-list-check"></i> Manajemen Pesanan</h1>
            <a href="/dashboard" class="back-btn">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <!-- Table Wrapper -->
        <div class="table-wrapper">
            <div class="table-header">
                <h2>Daftar Pesanan</h2>
                <div class="filter-section">
                    <button class="filter-btn active" onclick="filterByStatus('ALL')">Semua</button>
                    <button class="filter-btn" onclick="filterByStatus('pending')">Menunggu</button>
                    <button class="filter-btn" onclick="filterByStatus('confirmed')">Dikonfirmasi</button>
                    <button class="filter-btn" onclick="filterByStatus('rejected')">Ditolak</button>
                </div>
            </div>

            @if ($bookings->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>User</th>
                            <th>Jadwal</th>
                            <th>Kursi</th>
                            <th>Total Harga</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $index => $booking)
                            <tr class="row-{{ $booking->status }}">
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $booking->user->name }}</strong><br>
                                    <small style="color: #94a3b8;">{{ $booking->user->email }}</small>
                                </td>
                                <td>
                                    {{ $booking->schedule->route }}<br>
                                    <small style="color: #94a3b8;">
                                        {{ \Carbon\Carbon::parse($booking->schedule->departure_date)->format('d/m/Y H:i') }}
                                    </small>
                                </td>
                                <td>{{ $booking->total_seats }} kursi</td>
                                <td style="font-weight: 600;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                <td>
                                    @if ($booking->status === 'pending')
                                        <span class="badge badge-pending">⏱️ {{ ucfirst($booking->status) }}</span>
                                    @elseif ($booking->status === 'confirmed')
                                        <span class="badge badge-confirmed">✓ {{ ucfirst($booking->status) }}</span>
                                    @elseif ($booking->status === 'rejected')
                                        <span class="badge badge-rejected">✗ {{ ucfirst($booking->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <small>{{ $booking->created_at->format('d/m/Y H:i') }}</small>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        @if ($booking->status === 'pending')
                                            <button class="btn btn-confirm" onclick="showConfirmModal({{ $booking->id }}, '{{ $booking->user->name }}', {{ $booking->total_price }})">
                                                <i class="fas fa-check"></i> Konfirmasi
                                            </button>
                                            <button class="btn btn-reject" onclick="showRejectModal({{ $booking->id }}, '{{ $booking->user->name }}')">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        @else
                                            <span style="color: #94a3b8; font-size: 0.9rem;">Sudah {{ ucfirst($booking->status) }}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <p>Belum ada pesanan</p>
                    <small>Pesanan dari user akan muncul di sini</small>
                </div>
            @endif
        </div>
    </div>

    <!-- Confirm Modal -->
    <div class="modal" id="confirmModal">
        <div class="modal-content">
            <div class="modal-header">✓ Konfirmasi Pesanan</div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin mengonfirmasi pesanan ini?</p>
                <div class="modal-details" id="confirmDetails">
                    <!-- Details akan diisi oleh JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-cancel" onclick="closeConfirmModal()">Batal</button>
                <form id="confirmForm" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="modal-confirm-btn">Konfirmasi Pesanan</button>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal" id="rejectModal">
        <div class="modal-content">
            <div class="modal-header">✗ Tolak Pesanan</div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menolak pesanan ini? Stok akan dikembalikan otomatis.</p>
                <div class="modal-details" id="rejectDetails">
                    <!-- Details akan diisi oleh JavaScript -->
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-cancel" onclick="closeRejectModal()">Batal</button>
                <form id="rejectForm" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="modal-reject-btn">Tolak Pesanan</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showConfirmModal(bookingId, userName, totalPrice) {
            document.getElementById('confirmDetails').innerHTML = `
                <p><strong>Nama User:</strong> ${userName}</p>
                <p><strong>Total Pembayaran:</strong> Rp ${new Intl.NumberFormat('id-ID').format(totalPrice)}</p>
            `;
            document.getElementById('confirmForm').action = `/admin/bookings/confirm/${bookingId}`;
            document.getElementById('confirmModal').classList.add('active');
        }

        function closeConfirmModal() {
            document.getElementById('confirmModal').classList.remove('active');
        }

        function showRejectModal(bookingId, userName) {
            document.getElementById('rejectDetails').innerHTML = `
                <p><strong>Nama User:</strong> ${userName}</p>
                <p style="color: #dc2626;"><i class="fas fa-info-circle"></i> <strong>Stok akan dikembalikan otomatis</strong></p>
            `;
            document.getElementById('rejectForm').action = `/admin/bookings/reject/${bookingId}`;
            document.getElementById('rejectModal').classList.add('active');
        }

        function closeRejectModal() {
            document.getElementById('rejectModal').classList.remove('active');
        }

        // Close modal ketika clicked outside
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

        // Filter function (placeholder - bisa dikembangkan lebih lanjut)
        function filterByStatus(status) {
            // Update button active state
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');

            // Filter logic (opsional - bisa dikembangkan dengan AJAX)
            if (status === 'ALL') {
                document.querySelectorAll('tbody tr').forEach(row => {
                    row.style.display = '';
                });
            } else {
                document.querySelectorAll('tbody tr').forEach(row => {
                    if (row.classList.contains(`row-${status}`)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            }
        }
    </script>
</body>
</html>
