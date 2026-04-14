<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - E-Ticket</title>
    
    <!-- Font Awesome & Google Font -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4fa, #e2e8f2);
            min-height: 100vh;
            padding: 24px 20px;
        }
        .container { max-width: 1200px; margin: 0 auto; }
        
        /* Header */
        .header {
            background: white;
            border-radius: 24px;
            padding: 20px 28px;
            margin-bottom: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .header h2 {
            font-size: 1.4rem;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #1e3c72;
        }
        .nav-links {
            display: flex;
            gap: 16px;
        }
        .nav-links a {
            text-decoration: none;
            color: #2c5f8a;
            font-weight: 500;
            padding: 6px 12px;
            border-radius: 20px;
            transition: 0.2s;
        }
        .nav-links a:hover { background: #eef2f8; }
        
        /* Tabel */
        .section-title {
            font-size: 1.2rem;
            margin: 20px 0 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .table-wrapper {
            background: white;
            border-radius: 20px;
            overflow-x: auto;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
            min-width: 700px;
        }
        th {
            text-align: left;
            padding: 14px 16px;
            background: #f8fafc;
            color: #1e4663;
            border-bottom: 1px solid #e2e8f0;
        }
        td {
            padding: 12px 16px;
            border-bottom: 1px solid #f0f4fa;
        }
        tr:hover td { background: #fafdff; }
        
        .btn-book {
            background: #2c5f8a;
            color: white;
            text-decoration: none;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }
        .btn-book:hover { background: #1f4a6e; }
        
        .empty-state {
            background: white;
            text-align: center;
            padding: 40px;
            border-radius: 20px;
            color: #6c7a91;
        }
        
        /* POPUP MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            max-width: 350px;
            margin: 20px;
            padding: 28px 24px;
            border-radius: 28px;
            text-align: center;
            animation: fadeIn 0.2s ease;
        }
        .modal-content i {
            font-size: 3rem;
            color: #2c6e9e;
            margin-bottom: 12px;
        }
        .modal-content h3 {
            font-size: 1.3rem;
            margin-bottom: 8px;
        }
        .modal-content p {
            color: #5b6e8c;
            margin-bottom: 20px;
        }
        .modal-btn {
            background: #2c5f8a;
            color: white;
            border: none;
            padding: 10px 24px;
            border-radius: 40px;
            font-weight: 600;
            cursor: pointer;
        }
        .modal-btn:hover { background: #1f4a6e; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        hr { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h2><i class="fas fa-user-circle"></i> Selamat Datang, {{ Auth::user()->name }}</h2>
            <div class="nav-links">
                <a href="/history"><i class="fas fa-history"></i> Riwayat</a>
                <a href="/logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>

        <!-- Jadwal Penerbangan -->
        <div class="section-title">
            <i class="fas fa-plane-departure" style="color:#2c5f8a;"></i>
            <h3>Jadwal Penerbangan Tersedia</h3>
        </div>

        @if($schedules->isEmpty())
            <div class="empty-state">
                <i class="fas fa-calendar-times" style="font-size: 2rem; opacity: 0.5; margin-bottom: 10px; display: block;"></i>
                <p>Maaf, saat ini tidak ada jadwal penerbangan yang tersedia.</p>
            </div>
        @else
            <div class="table-wrapper">
                 <table>
                    <thead>
                        <tr><th>Pesawat</th><th>Asal</th><th>Tujuan</th><th>Keberangkatan</th><th>Harga</th><th>Sisa Kursi</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        @foreach($schedules as $item)
                        <tr>
                            <td><strong>{{ $item->plane_name }}</strong></td>
                            <td>{{ $item->origin }}</td>
                            <td>{{ $item->destination }}</td>
                            <td>{{ $item->departure }}</td>
                            <td>Rp {{ number_format($item->price) }}</td>
                            <td>{{ $item->stock }} kursi</td>
                            <td><a href="/booking/{{ $item->id }}" class="btn-book" data-id="{{ $item->id }}"><i class="fas fa-shopping-cart"></i> Pesan</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- POPUP SUKSES BOOKING -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <i class="fas fa-check-circle"></i>
            <h3>Pemesanan Berhasil!</h3>
            <p>Tiket Anda telah dipesan. Silakan cek riwayat pemesanan.</p>
            <button class="modal-btn" onclick="window.location.href='/history'">Lihat Riwayat</button>
        </div>
    </div>

    <script>
        // Cek parameter URL untuk menampilkan popup
        function getQueryParam(param) {
            const urlParams = new URLSearchParams(window.location.search);
            return urlParams.get(param);
        }

        // Tampilkan popup jika booking=success
        if (getQueryParam('booking') === 'success') {
            document.getElementById('successModal').style.display = 'flex';
            
            // Hapus parameter dari URL tanpa reload
            const newUrl = window.location.pathname;
            window.history.replaceState({}, document.title, newUrl);
        }

        // Tutup modal jika klik di luar
        const modal = document.getElementById('successModal');
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                modal.style.display = 'none';
                window.location.href = '/dashboard';
            }
        });
    </script>
</body>
</html>