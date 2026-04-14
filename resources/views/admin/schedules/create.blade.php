<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Tambah Jadwal Baru - Admin E-Ticket</title>
    
    <!-- Font Awesome 6 (Free Icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <!-- Google Font: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #eef2f8 0%, #e0e6f0 100%);
            min-height: 100vh;
            padding: 32px 20px;
        }

        /* Container utama seperti card modern */
        .form-card {
            max-width: 640px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 32px;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.2), 0 1px 3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        /* Header dengan gradien */
        .card-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2b4e8c 100%);
            padding: 28px 32px;
            color: white;
        }

        .card-header h2 {
            font-size: 1.7rem;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -0.3px;
        }

        .card-header h2 i {
            font-size: 1.8rem;
        }

        .card-header .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            font-size: 0.85rem;
            margin-top: 12px;
            transition: all 0.2s;
            font-weight: 500;
        }

        .card-header .back-link:hover {
            color: white;
            gap: 12px;
        }

        /* Konten form */
        .card-content {
            padding: 32px;
        }

        /* Grup form modern */
        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            font-size: 0.85rem;
            color: #1e3a5f;
            margin-bottom: 8px;
        }

        label i {
            color: #2c5f8a;
            width: 20px;
            font-size: 0.9rem;
        }

        .required-star {
            color: #e53e3e;
            font-size: 0.8rem;
            margin-left: 4px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.2s ease;
            background: #ffffff;
            color: #1e293b;
        }

        input:focus {
            outline: none;
            border-color: #2c5f8a;
            box-shadow: 0 0 0 3px rgba(44, 95, 138, 0.1);
        }

        input::placeholder {
            color: #a0afc0;
            font-size: 0.85rem;
        }

        /* Input number styling */
        input[type="number"] {
            -moz-appearance: textfield;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 0.5;
        }

        /* Tombol simpan */
        .btn-submit {
            width: 100%;
            background: linear-gradient(95deg, #2c5f8a, #1f4a6e);
            border: none;
            padding: 14px 20px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 1rem;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-top: 12px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
        }

        .btn-submit:hover {
            background: linear-gradient(95deg, #1f4a6e, #153c58);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(44, 95, 138, 0.25);
        }

        /* Pesan validasi ringan (opsional) */
        .hint-text {
            font-size: 0.7rem;
            color: #7c8ea0;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        hr {
            display: none;
        }

        /* Responsive */
        @media (max-width: 550px) {
            .card-content {
                padding: 24px;
            }
            .card-header {
                padding: 22px 24px;
            }
            .card-header h2 {
                font-size: 1.4rem;
            }
        }

        /* Group inline untuk harga & stok (opsional tetap rapi) */
        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 500px) {
            .two-columns {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="form-card">
        <!-- Header dengan judul & link kembali -->
        <div class="card-header">
            <h2>
                <i class="fas fa-plus-circle"></i> 
                Tambah Jadwal Baru
            </h2>
            <a href="/dashboard" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard Admin
            </a>
        </div>

        <div class="card-content">
            <!-- Form dengan semua field yang diperlukan -->
            <form action="/admin/schedules/store" method="POST">
                @csrf

                <!-- Nama Pesawat -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-plane"></i> Nama Pesawat 
                        <span class="required-star">*</span>
                    </label>
                    <input type="text" name="plane_name" 
                           placeholder="Contoh: Garuda Indonesia GA-123" 
                           required autocomplete="off">
                    <div class="hint-text">
                        <i class="fas fa-info-circle"></i> Masukkan nama & nomor penerbangan
                    </div>
                </div>

                <!-- Asal & Tujuan (2 kolom) -->
                <div class="two-columns">
                    <div class="form-group">
                        <label><i class="fas fa-map-marker-alt"></i> Asal <span class="required-star">*</span></label>
                        <input type="text" name="origin" placeholder="Contoh: Jakarta (CGK)" required>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-flag-checkered"></i> Tujuan <span class="required-star">*</span></label>
                        <input type="text" name="destination" placeholder="Contoh: Bali (DPS)" required>
                    </div>
                </div>

                <!-- Waktu Keberangkatan -->
                <div class="form-group">
                    <label><i class="far fa-calendar-alt"></i> Waktu Keberangkatan <span class="required-star">*</span></label>
                    <input type="datetime-local" name="departure" required>
                    <div class="hint-text">
                        <i class="fas fa-clock"></i> Format tanggal & jam lokal
                    </div>
                </div>

                <!-- Harga & Stok (2 kolom) -->
                <div class="two-columns">
                    <div class="form-group">
                        <label><i class="fas fa-tag"></i> Harga per Tiket <span class="required-star">*</span></label>
                        <input type="number" name="price" placeholder="Contoh: 1500000" required>
                        <div class="hint-text">Dalam Rupiah (IDR)</div>
                    </div>
                    <div class="form-group">
                        <label><i class="fas fa-chair"></i> Stok Kursi <span class="required-star">*</span></label>
                        <input type="number" name="stock" placeholder="Contoh: 50" required>
                        <div class="hint-text">Jumlah kursi tersedia</div>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Simpan Jadwal Penerbangan
                </button>
            </form>
        </div>
    </div>
</body>
</html>