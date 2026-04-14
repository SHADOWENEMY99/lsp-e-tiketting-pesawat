<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Detail Pemesanan - E-Ticket</title>
    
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
            background: linear-gradient(135deg, #eef2f8 0%, #e0e8f2 100%);
            min-height: 100vh;
            padding: 32px 20px;
        }

        /* Container utama dengan efek card premium */
        .booking-card {
            max-width: 680px;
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

        .card-header .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.9);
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

        /* Konten utama */
        .card-content {
            padding: 28px 32px 32px 32px;
        }

        /* Flight info card */
        .flight-info-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 24px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid #eef2f8;
        }

        .flight-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px dashed #dce5f0;
        }

        .flight-header i {
            font-size: 1.8rem;
            color: #2c5f8a;
        }

        .flight-header h3 {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1e4663;
            margin: 0;
        }

        .info-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;
            padding: 6px 0;
        }

        .info-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #5b6e8c;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-label i {
            width: 20px;
            font-size: 0.85rem;
        }

        .info-value {
            font-weight: 600;
            color: #1e2f41;
            text-align: right;
        }

        .route-arrow {
            margin: 0 4px;
            color: #7c8ea0;
        }

        .price-value {
            color: #2c6e9e;
            font-size: 1.05rem;
        }

        .stock-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #e0f2e9;
            color: #0c6b4b;
        }

        .stock-low {
            background: #ffe5e5;
            color: #b91c1c;
        }

        /* Form styling */
        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            color: #1e3a5f;
            margin-bottom: 8px;
        }

        label i {
            color: #2c5f8a;
            width: 20px;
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

        /* Total harga section */
        .total-section {
            background: linear-gradient(135deg, #f0f6fe 0%, #e8f0fa 100%);
            border-radius: 20px;
            padding: 18px 24px;
            margin: 20px 0 24px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            border: 1px solid #dce9f5;
        }

        .total-label {
            font-weight: 700;
            font-size: 1rem;
            color: #1e3a5f;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .total-amount {
            font-size: 1.7rem;
            font-weight: 800;
            color: #1f6392;
            letter-spacing: -0.5px;
        }

        /* Payment section */
        .payment-section {
            background: #ffffff;
            border: 1px solid #eef2f8;
            border-radius: 20px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.02);
        }

        .payment-section h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: #1e4663;
        }

        /* Field nomor referensi (No Req) - Dinamis */
        .dynamic-field {
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .dynamic-field.hidden {
            display: none;
        }

        .info-hint {
            font-size: 0.7rem;
            color: #5b6e8c;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .info-hint i {
            font-size: 0.65rem;
        }

        /* Tombol utama */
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
            box-shadow: 0 4px 12px rgba(44, 95, 138, 0.2);
        }

        .btn-submit:hover {
            background: linear-gradient(95deg, #1f4a6e, #153c58);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(44, 95, 138, 0.3);
        }

        /* Warning stok */
        .stock-warning {
            font-size: 0.7rem;
            color: #c2410c;
            margin-top: 6px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Responsive */
        @media (max-width: 550px) {
            .card-content {
                padding: 20px;
            }
            .card-header {
                padding: 22px 24px;
            }
            .total-amount {
                font-size: 1.3rem;
            }
            .info-row {
                flex-direction: column;
                gap: 6px;
            }
            .info-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="booking-card">
        <!-- Header -->
        <div class="card-header">
            <h2>
                <i class="fas fa-ticket-alt"></i> 
                Konfirmasi Pemesanan
            </h2>
            <a href="/dashboard" class="back-link">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Jadwal
            </a>
        </div>

        <div class="card-content">
            <!-- Rincian Pesawat dengan desain lebih rapi -->
            <div class="flight-info-card">
                <div class="flight-header">
                    <i class="fas fa-plane-departure"></i>
                    <h3>Detail Penerbangan</h3>
                </div>
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-fan"></i> Nama Pesawat</span>
                        <span class="info-value"><strong>{{ $schedule->plane_name }}</strong></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-map-marker-alt"></i> Rute</span>
                        <span class="info-value">
                            {{ $schedule->origin }} 
                            <i class="fas fa-long-arrow-alt-right route-arrow"></i> 
                            {{ $schedule->destination }}
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="far fa-calendar-alt"></i> Keberangkatan</span>
                        <span class="info-value">{{ $schedule->departure }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-tag"></i> Harga per Kursi</span>
                        <span class="info-value price-value">Rp {{ number_format($schedule->price) }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-chairs"></i> Stok Tersedia</span>
                        <span class="info-value">
                            <span class="stock-badge {{ $schedule->stock <= 3 ? 'stock-low' : '' }}">
                                <i class="fas fa-chair"></i> {{ $schedule->stock }} Kursi
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Form Pemesanan -->
            <form action="/booking/{{ $schedule->id }}" method="POST">
                @csrf

                <!-- Jumlah Kursi -->
                <div class="form-group">
                    <label><i class="fas fa-user-plus"></i> Jumlah Kursi</label>
                    <input type="number" name="total_seats" id="input_kursi" 
                           min="1" max="{{ $schedule->stock }}" 
                           value="1" required>
                    @if($schedule->stock <= 5)
                    <div class="stock-warning" id="maxWarning">
                        <i class="fas fa-exclamation-triangle"></i> Stok terbatas! Maksimal {{ $schedule->stock }} kursi
                    </div>
                    @endif
                </div>

                <!-- Total Harga (Live) -->
                <div class="total-section">
                    <span class="total-label">
                        <i class="fas fa-calculator"></i> Total Harga
                    </span>
                    <span class="total-amount" id="total_harga">Rp {{ number_format($schedule->price) }}</span>
                </div>

                <!-- Metode Pembayaran -->
                <div class="payment-section">
                    <h3>
                        <i class="fas fa-credit-card"></i> 
                        Metode Pembayaran
                    </h3>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <select name="payment_method" id="payment_method" required>
                            <option value="" disabled selected>-- Pilih Metode Pembayaran --</option>
                            <option value="transfer">
                                <i class="fas fa-university"></i> Transfer Bank
                            </option>
                            <option value="ewallet">
                                <i class="fas fa-mobile-alt"></i> E-Wallet (GoPay, OVO, Dana)
                            </option>
                            <option value="cod">
                                <i class="fas fa-money-bill-wave"></i> Bayar di Tempat
                            </option>
                        </select>
                    </div>

                    <!-- ======================= -->
                    <!-- DINAMIS: FIELD NOMOR REFERENSI (NO REQ) KHUSUS E-WALLET -->
                    <!-- ======================= -->
                    <div id="refNumberContainer" class="dynamic-field hidden">
                        <div class="form-group">
                            <label><i class="fas fa-qrcode"></i> Nomor Referensi (No Req) E-Wallet</label>
                            <input type="text" name="ref_number" id="ref_number" 
                                   placeholder="Contoh: 081234567890 / 1234567890" 
                                   autocomplete="off">
                            <div class="info-hint">
                                <i class="fas fa-info-circle"></i> 
                                Masukkan nomor handphone/ID akun E-Wallet Anda untuk keperluan verifikasi pembayaran.
                            </div>
                        </div>
                    </div>

                    <!-- Catatan Opsional -->
                    <div class="form-group">
                        <label><i class="fas fa-pen-alt"></i> Catatan (Opsional)</label>
                        <input type="text" name="note" 
                               placeholder="Contoh: Transfer via BCA / No referensi" 
                               autocomplete="off">
                    </div>
                </div>

                <!-- Tombol Konfirmasi -->
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="fas fa-check-circle"></i> Konfirmasi & Lanjutkan Pembayaran
                </button>
            </form>
        </div>
    </div>

    <!-- Script untuk update total harga + validasi nomor referensi -->
    <script>
        // ----- 1. Total harga dinamis -----
        const inputKursi = document.getElementById('input_kursi');
        const displayTotal = document.getElementById('total_harga');
        const hargaSatuan = {{ $schedule->price }};
        const maxStock = {{ $schedule->stock }};

        function updateTotal() {
            let jumlah = parseInt(inputKursi.value) || 0;
            
            // Validasi agar tidak melebihi stok
            if (jumlah > maxStock) {
                jumlah = maxStock;
                inputKursi.value = maxStock;
            }
            if (jumlah < 1) {
                jumlah = 1;
                inputKursi.value = 1;
            }
            
            const total = jumlah * hargaSatuan;
            displayTotal.innerText = "Rp " + total.toLocaleString('id-ID');
        }

        inputKursi.addEventListener('input', updateTotal);
        inputKursi.addEventListener('change', updateTotal);
        
        // Inisialisasi total awal
        updateTotal();

        // ----- 2. Fitur No Req (Nomor Referensi) untuk E-Wallet -----
        const paymentMethodSelect = document.getElementById('payment_method');
        const refNumberContainer = document.getElementById('refNumberContainer');
        const refNumberInput = document.getElementById('ref_number');
        const submitBtn = document.getElementById('submitBtn');
        const form = document.querySelector('form');

        // Fungsi untuk toggle visibility field nomor referensi
        function toggleRefNumberField() {
            const selectedMethod = paymentMethodSelect.value;
            
            if (selectedMethod === 'ewallet') {
                // Tampilkan field No Req dan jadikan required
                refNumberContainer.classList.remove('hidden');
                refNumberInput.setAttribute('required', 'required');
                // Tambahkan sedikit animasi highlight (opsional)
                refNumberInput.style.transition = '0.2s';
                // placeholder spesifik
                refNumberInput.placeholder = "Masukkan No HP / ID E-Wallet (contoh: 081234567890)";
            } else {
                // Sembunyikan field No Req dan hapus required
                refNumberContainer.classList.add('hidden');
                refNumberInput.removeAttribute('required');
                refNumberInput.value = ''; // kosongkan value agar tidak terkirim
                refNumberInput.placeholder = "Contoh: 081234567890 / 1234567890";
            }
        }

        // Event listener untuk perubahan metode pembayaran
        paymentMethodSelect.addEventListener('change', toggleRefNumberField);

        // Validasi tambahan sebelum submit: jika e-wallet dipilih, pastikan nomor referensi diisi
        form.addEventListener('submit', function(event) {
            const selectedMethod = paymentMethodSelect.value;
            
            if (selectedMethod === 'ewallet') {
                const refValue = refNumberInput.value.trim();
                if (refValue === '') {
                    event.preventDefault();
                    alert('⚠️ Harap isi Nomor Referensi (No Req) E-Wallet terlebih dahulu.\nContoh: Nomor handphone atau ID akun Anda.');
                    refNumberInput.focus();
                    refNumberContainer.classList.remove('hidden'); // pastikan terlihat
                    // tambahkan efek merah tipis
                    refNumberInput.style.borderColor = '#e53e3e';
                    setTimeout(() => {
                        refNumberInput.style.borderColor = '#e2e8f0';
                    }, 2000);
                    return false;
                }
                
                // Validasi minimal panjang angka (opsional, cukup warning sederhana)
                if (refValue.length < 5) {
                    event.preventDefault();
                    alert('📱 Nomor Referensi terlalu pendek. Harap masukkan nomor handphone/ID E-Wallet yang valid.');
                    refNumberInput.focus();
                    return false;
                }
            }
            
            // Jika metode selain ewallet, tidak perlu validasi ref_number
            return true;
        });

        // Panggil sekali untuk inisialisasi (karena default tidak ada pilihan, field tetap tersembunyi)
        // Saat halaman pertama kali, tidak ada metode terpilih -> sembunyikan field No Req
        toggleRefNumberField();

        // Tambahkan event styling saat input aktif untuk No Req
        refNumberInput.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.style.borderColor = '#2c5f8a';
            } else {
                this.style.borderColor = '#e2e8f0';
            }
        });
        
        // Tambahkan pesan interaktif pada dropdown (opsional)
        console.log('Sistem siap: No Req hanya muncul jika memilih E-Wallet.');
    </script>
</body>
</html>