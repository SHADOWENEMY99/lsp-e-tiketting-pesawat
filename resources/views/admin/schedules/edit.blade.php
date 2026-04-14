<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Edit Jadwal Penerbangan - E-Ticket Admin</title>
    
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
            background: linear-gradient(135deg, #eef2f8 0%, #dce5f0 100%);
            min-height: 100vh;
            padding: 32px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Container utama dengan efek card premium */
        .edit-card {
            max-width: 580px;
            width: 100%;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 32px;
            box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.2), 0 1px 3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            transition: transform 0.2s ease;
        }

        /* Header dengan background gradien */
        .card-header {
            background: linear-gradient(135deg, #1e3c72 0%, #2b4e8c 100%);
            padding: 28px 32px;
            color: white;
            position: relative;
        }

        .card-header h2 {
            font-size: 1.75rem;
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

        .card-header .subtitle {
            font-size: 0.85rem;
            opacity: 0.85;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 4px;
        }

        .card-header .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            font-size: 0.85rem;
            margin-top: 16px;
            transition: all 0.2s;
            font-weight: 500;
        }

        .card-header .back-link:hover {
            color: white;
            gap: 12px;
        }

        /* Konten utama */
        .card-content {
            padding: 32px;
        }

        /* Form styling premium */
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
            font-size: 0.95rem;
        }

        label .required-star {
            color: #ef4444;
            font-size: 0.8rem;
            margin-left: 4px;
        }

        input, select {
            width: 100%;
            padding: 12px 16px;
            font-size: 0.95rem;
            font-family: 'Inter', sans-serif;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.2s;
            background: white;
            color: #1e293b;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2c5f8a;
            box-shadow: 0 0 0 3px rgba(44, 95, 138, 0.1);
        }

        input:hover, select:hover {
            border-color: #94a3b8;
        }

        /* Input number styling */
        input[type="number"] {
            -moz-appearance: textfield;
        }
        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 0.5;
        }

        /* Info hint untuk field tertentu */
        .info-hint {
            font-size: 0.7rem;
            color: #6c7a91;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-hint i {
            font-size: 0.65rem;
            color: #8ba0bc;
        }

        /* Preview info card (ringkasan data lama) */
        .preview-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 20px;
            padding: 16px 20px;
            margin-bottom: 28px;
            border: 1px solid #eef2f8;
        }

        .preview-card h4 {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #5b6e8c;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .preview-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 0.85rem;
        }

        .preview-item {
            flex: 1;
            min-width: 120px;
        }

        .preview-label {
            color: #6c7a91;
            font-size: 0.7rem;
            margin-bottom: 4px;
        }

        .preview-value {
            font-weight: 600;
            color: #1e4663;
            word-break: break-word;
        }

        /* Tombol aksi */
        .action-buttons {
            display: flex;
            gap: 16px;
            margin-top: 8px;
        }

        .btn-update {
            flex: 1;
            background: linear-gradient(95deg, #2c5f8a, #1f4a6e);
            border: none;
            padding: 14px 20px;
            border-radius: 40px;
            font-weight: 700;
            font-size: 0.95rem;
            color: white;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 12px rgba(44, 95, 138, 0.2);
        }

        .btn-update:hover {
            background: linear-gradient(95deg, #1f4a6e, #153c58);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(44, 95, 138, 0.3);
        }

        .btn-reset {
            background: #f1f5f9;
            border: 1.5px solid #e2e8f0;
            padding: 12px 20px;
            border-radius: 40px;
            font-weight: 600;
            font-size: 0.9rem;
            color: #475569;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-reset:hover {
            background: #e2e8f0;
            border-color: #cbd5e1;
        }

        /* Separator halus */
        .separator {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 20px 0;
        }

        /* Responsive */
        @media (max-width: 550px) {
            body {
                padding: 16px;
            }
            .card-content {
                padding: 24px;
            }
            .card-header {
                padding: 22px 24px;
            }
            .card-header h2 {
                font-size: 1.4rem;
            }
            .action-buttons {
                flex-direction: column;
            }
            .preview-grid {
                flex-direction: column;
                gap: 8px;
            }
        }

        /* Animasi fade in */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .edit-card {
            animation: fadeInUp 0.4s ease-out;
        }
    </style>
</head>
<body>
    <div class="edit-card">
        <!-- Header -->
        <div class="card-header">
            <h2>
                <i class="fas fa-edit"></i> 
                Edit Jadwal
            </h2>
            <div class="subtitle">
                <i class="fas fa-plane-departure"></i> 
                Perbarui data penerbangan dengan benar
            </div>
            <a href="/dashboard" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        <div class="card-content">
            <!-- Preview data lama (informasi tambahan agar user tahu data apa yang sedang diedit) -->
            <div class="preview-card">
                <h4>
                    <i class="fas fa-info-circle"></i> 
                    Data Saat Ini
                </h4>
                <div class="preview-grid">
                    <div class="preview-item">
                        <div class="preview-label">Pesawat</div>
                        <div class="preview-value">{{ $schedule->plane_name }}</div>
                    </div>
                    <div class="preview-item">
                        <div class="preview-label">Rute</div>
                        <div class="preview-value">{{ $schedule->origin }} → {{ $schedule->destination }}</div>
                    </div>
                    <div class="preview-item">
                        <div class="preview-label">Keberangkatan</div>
                        <div class="preview-value">{{ \Carbon\Carbon::parse($schedule->departure)->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="preview-item">
                        <div class="preview-label">Harga / Kursi</div>
                        <div class="preview-value">Rp {{ number_format($schedule->price, 0, ',', '.') }}</div>
                    </div>
                    <div class="preview-item">
                        <div class="preview-label">Stok Tersedia</div>
                        <div class="preview-value">{{ $schedule->stock }} kursi</div>
                    </div>
                </div>
            </div>

            <!-- Form Edit -->
            <form action="/admin/schedules/update/{{ $schedule->id }}" method="POST" id="editForm">
                @csrf

                <!-- Nama Pesawat -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-fan"></i> 
                        Nama Pesawat
                        <span class="required-star">*</span>
                    </label>
                    <input type="text" name="plane_name" value="{{ $schedule->plane_name }}" 
                           placeholder="Contoh: Boeing 737-800" required>
                </div>

                <!-- Asal & Tujuan dalam 1 baris (flex) untuk desktop -->
                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1;">
                        <label>
                            <i class="fas fa-map-marker-alt"></i> 
                            Kota Asal
                            <span class="required-star">*</span>
                        </label>
                        <input type="text" name="origin" value="{{ $schedule->origin }}" 
                               placeholder="Contoh: Jakarta (CGK)" required>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>
                            <i class="fas fa-flag-checkered"></i> 
                            Kota Tujuan
                            <span class="required-star">*</span>
                        </label>
                        <input type="text" name="destination" value="{{ $schedule->destination }}" 
                               placeholder="Contoh: Surabaya (SUB)" required>
                    </div>
                </div>

                <!-- Waktu Keberangkatan -->
                <div class="form-group">
                    <label>
                        <i class="far fa-calendar-alt"></i> 
                        Waktu Keberangkatan
                        <span class="required-star">*</span>
                    </label>
                    <input type="datetime-local" name="departure" 
                           value="{{ date('Y-m-d\TH:i', strtotime($schedule->departure)) }}" required>
                    <div class="info-hint">
                        <i class="fas fa-clock"></i> 
                        Format: Tanggal dan Jam (waktu setempat)
                    </div>
                </div>

                <!-- Harga & Stok dalam 1 baris -->
                <div style="display: flex; gap: 16px; flex-wrap: wrap;">
                    <div class="form-group" style="flex: 1;">
                        <label>
                            <i class="fas fa-tag"></i> 
                            Harga per Tiket
                            <span class="required-star">*</span>
                        </label>
                        <input type="number" name="price" value="{{ $schedule->price }}" 
                               placeholder="Contoh: 850000" required>
                        <div class="info-hint">
                            <i class="fas fa-rupiah-sign"></i> 
                            Dalam Rupiah (IDR)
                        </div>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>
                            <i class="fas fa-chairs"></i> 
                            Stok Kursi
                            <span class="required-star">*</span>
                        </label>
                        <input type="number" name="stock" value="{{ $schedule->stock }}" 
                               placeholder="Maksimal kursi tersedia" required>
                        <div class="info-hint">
                            <i class="fas fa-info-circle"></i> 
                            Jumlah kursi yang tersedia untuk dipesan
                        </div>
                    </div>
                </div>

                <div class="separator"></div>

                <!-- Tombol Aksi -->
                <div class="action-buttons">
                    <button type="button" class="btn-reset" onclick="resetForm()">
                        <i class="fas fa-undo-alt"></i> Reset
                    </button>
                    <button type="submit" class="btn-update">
                        <i class="fas fa-save"></i> Update Jadwal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi reset form ke nilai awal (nilai dari server)
        function resetForm() {
            const form = document.getElementById('editForm');
            const originalValues = {
                plane_name: "{{ $schedule->plane_name }}",
                origin: "{{ $schedule->origin }}",
                destination: "{{ $schedule->destination }}",
                departure: "{{ date('Y-m-d\TH:i', strtotime($schedule->departure)) }}",
                price: "{{ $schedule->price }}",
                stock: "{{ $schedule->stock }}"
            };
            
            for (const [name, value] of Object.entries(originalValues)) {
                const input = form.querySelector(`[name="${name}"]`);
                if (input) {
                    input.value = value;
                    // Tambahkan efek highlight sesaat
                    input.style.transition = '0.2s';
                    input.style.borderColor = '#f59e0b';
                    setTimeout(() => {
                        input.style.borderColor = '#e2e8f0';
                    }, 1000);
                }
            }
            
            // Optional: tampilkan notifikasi kecil
            const btnReset = document.querySelector('.btn-reset');
            const originalText = btnReset.innerHTML;
            btnReset.innerHTML = '<i class="fas fa-check"></i> Reset ke awal';
            setTimeout(() => {
                btnReset.innerHTML = originalText;
            }, 1500);
        }
        
        // Validasi tambahan sebelum submit (opsional)
        document.getElementById('editForm').addEventListener('submit', function(e) {
            const price = parseFloat(this.querySelector('[name="price"]').value);
            const stock = parseInt(this.querySelector('[name="stock"]').value);
            
            if (price <= 0) {
                e.preventDefault();
                alert('⚠️ Harga per tiket harus lebih besar dari 0');
                return false;
            }
            
            if (stock < 0) {
                e.preventDefault();
                alert('⚠️ Stok kursi tidak boleh negatif');
                return false;
            }
            
            if (stock > 999) {
                const confirm = window.confirm('⚠️ Stok kursi sangat besar (' + stock + '). Apakah Anda yakin?');
                if (!confirm) {
                    e.preventDefault();
                    return false;
                }
            }
            
            return true;
        });
    </script>
</body>
</html>