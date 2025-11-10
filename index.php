<?php
/**
 * Menghitung biaya pengiriman berdasarkan jarak dan biaya per km
 *
 * @param float $biaya_dasar Biaya dasar platform
 * @param float $jarak Jarak tempuh dalam kilometer
 * @param float $biaya_per_km Biaya per kilometer
 * @return float Total biaya pengiriman
 */
function hitung_biaya_kirim($biaya_dasar, $jarak, $biaya_per_km) {
    return $biaya_dasar + ($jarak * $biaya_per_km);
}

// Array jenis layanan kurir dengan harga per km
$layanan_kurir = [
    [
        'nama' => 'Reguler',
        'harga_km' => 3000,
        'deskripsi' => 'Pengiriman standar 1-3 hari kerja',
        'biaya_dasar' => 8000
    ],
    [
        'nama' => 'Ekspres',
        'harga_km' => 4000,
        'deskripsi' => 'Pengiriman lebih cepat 1-2 hari kerja',
        'biaya_dasar' => 10000
    ],
    [
        'nama' => 'Same Day',
        'harga_km' => 5000,
        'deskripsi' => 'Dikirim dan sampai di hari yang sama',
        'biaya_dasar' => 15000
    ],
    [
        'nama' => 'Instant',
        'harga_km' => 7000,
        'deskripsi' => 'Diantar dalam hitungan jam',
        'biaya_dasar' => 20000
    ],
    [
        'nama' => 'Drone Delivery',
        'harga_km' => 10000,
        'deskripsi' => 'Pengiriman menggunakan drone, paling cepat',
        'biaya_dasar' => 30000
    ]
];

// Mengurutkan array secara ascending (A-Z)
sort($layanan_kurir);

// Inisialisasi variabel
$biaya_dasar = 0;
$tarif_per_km = 0;
$total_biaya = 0;
$show_result = false;

// Proses form jika disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? htmlspecialchars($_POST['nama']) : '';
    $no_hp = isset($_POST['no_hp']) ? htmlspecialchars($_POST['no_hp']) : '';
    $jenis_layanan = isset($_POST['layanan']) ? $_POST['layanan'] : '';
    $jarak = isset($_POST['jarak']) ? floatval($_POST['jarak']) : 0;

    // Set biaya dasar dan tarif per km berdasarkan jenis layanan yang dipilih
    if (isset($_POST['layanan']) && is_numeric($_POST['layanan'])) {
        $selected_layanan = (int)$_POST['layanan'];
        if (isset($layanan_kurir[$selected_layanan])) {
            $jenis_layanan = $layanan_kurir[$selected_layanan]['nama'];
            $biaya_dasar = $layanan_kurir[$selected_layanan]['biaya_dasar'];
            $tarif_per_km = $layanan_kurir[$selected_layanan]['harga_km'];
        } else {
            $biaya_dasar = 0;
            $tarif_per_km = 0;
        }
    } else {
        $biaya_dasar = 0;
        $tarif_per_km = 0;
    }

    // Hitung total biaya
    $total_biaya = hitung_biaya_kirim($biaya_dasar, $jarak, $tarif_per_km);
    $show_result = true;

    // Simpan ke array
    $data = [
        'nama' => $nama,
        'no_hp' => $no_hp,
        'layanan' => $jenis_layanan,
        'jarak' => $jarak,
        'total_biaya' => $total_biaya,
        'waktu' => date('Y-m-d H:i:s')
    ];

    // Baca data yang sudah ada
    $file = 'data/orders.json';
    $existing_data = [];
    
    // Buat direktori data jika belum ada
    if (!file_exists('data')) {
        mkdir('data', 0777, true);
    }
    
    if (file_exists($file)) {
        $existing_data = json_decode(file_get_contents($file), true) ?: [];
    }

    // Tambahkan data baru
    $existing_data[] = $data;

    // Simpan ke file JSON
    file_put_contents($file, json_encode($existing_data, JSON_PRETTY_PRINT));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan Kurir Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #4e73df;
            --secondary: #858796;
            --success: #1cc88a;
        }
        body {
            background-color: #f8f9fc;
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            padding: 20px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.5rem;
        }
        .card-header h6 {
            color: #4e73df;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.8rem;
            margin: 0;
        }
        .form-control, .form-select {
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
        .btn-primary {
            background-color: var(--primary);
            border: none;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
        }
        .logo {
            height: 40px;
            margin-right: 15px;
        }
        .form-label {
            font-weight: 600;
            font-size: 0.8rem;
            margin-bottom: 0.3rem;
            color: #5a5c69;
        }
        .btn-primary {
            background-color: #4e73df;
            border: none;
            padding: 10px 25px;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #2e59d9;
        }
        .result-box {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid #4e73df;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center justify-content-center mb-4">
                    <img src="img/logo.png" alt="Logo" style="height: 70px; margin-right: 20px;">
                    <div>
                        <h2 class="text-primary mb-1">Form Pemesanan Kurir Online</h2>
                        <p class="text-muted mb-0">Lengkapi form di bawah ini untuk melakukan pemesanan</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold">Data Pemesanan</h6>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama" class="form-label">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control" id="nama" name="nama" required 
                                               placeholder="Masukkan nama lengkap"
                                               value="<?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?>">
                                    </div>
                                    <div class="invalid-feedback">
                                        Mohon isi nama lengkap Anda.
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="no_hp" class="form-label">Nomor HP</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                        <input type="tel" class="form-control" id="no_hp" name="no_hp" required
                                               placeholder="Contoh: 081234567890"
                                               value="<?php echo isset($no_hp) ? htmlspecialchars($no_hp) : ''; ?>">
                                    </div>
                                    <div class="invalid-feedback">
                                        Mohon isi nomor HP yang valid.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="layanan" class="form-label">Jenis Layanan</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-truck"></i></span>
                                    <select class="form-select" id="layanan" name="layanan" required onchange="updateLayananDeskripsi(this)">
                                        <option value="" disabled selected>Pilih Jenis Layanan</option>
                                        <?php foreach ($layanan_kurir as $index => $layanan): ?>
                                            <option value="<?php echo $index; ?>" 
                                                data-harga="<?php echo $layanan['harga_km']; ?>"
                                                data-deskripsi="<?php echo htmlspecialchars($layanan['deskripsi']); ?>"
                                                data-biaya-dasar="<?php echo $layanan['biaya_dasar']; ?>"
                                                <?php echo (isset($selected_layanan) && $selected_layanan == $index) ? 'selected' : ''; ?>>
                                                <?php echo $layanan['nama']; ?> (Rp <?php echo number_format($layanan['harga_km'], 0, ',', '.'); ?>/km)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="invalid-feedback">
                                    Pilih jenis layanan pengiriman.
                                </div>
                                <small id="layananDeskripsi" class="form-text text-muted mt-2">
                                    <?php 
                                    if (isset($selected_layanan) && isset($layanan_kurir[$selected_layanan])) {
                                        echo $layanan_kurir[$selected_layanan]['deskripsi'];
                                    } else {
                                        echo 'Pilih jenis layanan untuk melihat deskripsi';
                                    }
                                    ?>
                                </small>
                            </div>

                            <div class="mb-4">
                                <label for="jarak" class="form-label">Jarak Pengiriman (km)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-route"></i></span>
                                    <input type="number" class="form-control" id="jarak" name="jarak" 
                                           min="0.1" step="0.1" required placeholder="Contoh: 5.5"
                                           value="<?php echo isset($jarak) ? $jarak : ''; ?>">
                                </div>
                                <div class="invalid-feedback">
                                    Masukkan jarak pengiriman yang valid (minimal 0.1 km).
                                </div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-block py-2" name="hitung">
                                    <i class="fas fa-calculator me-2"></i>Hitung Biaya
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <?php if ($show_result): ?>
                <div class="card mt-4 border-left-success" style="background-color: #e8f5e9;">
                    <div class="card-header py-3" style="background-color: #c8e6c9; border-bottom: 1px solid #a5d6a7;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-success">Rincian Biaya Pengiriman</h6>
                            <span class="badge bg-success">Pemesanan Berhasil</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <span class="text-muted">Nama</span>
                                    <p class="mb-0 font-weight-bold"><?php echo htmlspecialchars($nama); ?></p>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">No. HP</span>
                                    <p class="mb-0 font-weight-bold"><?php echo htmlspecialchars($no_hp); ?></p>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">Jenis Layanan</span>
                                    <p class="mb-0 font-weight-bold"><?php echo htmlspecialchars($jenis_layanan); ?></p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-2">
                                    <span class="text-muted">Jarak</span>
                                    <p class="mb-0 font-weight-bold"><?php echo number_format($jarak, 1, ',', '.'); ?> km</p>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">Biaya Dasar</span>
                                    <p class="mb-0 font-weight-bold">Rp <?php echo number_format($biaya_dasar, 0, ',', '.'); ?></p>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">Tarif per km</span>
                                    <p class="mb-0 font-weight-bold">Rp <?php echo number_format($tarif_per_km, 0, ',', '.'); ?></p>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="text-center py-2">
                            <h5 class="text-primary mb-1">Total Biaya Pengiriman</h5>
                            <h2 class="font-weight-bold text-primary">Rp <?php echo number_format($total_biaya, 0, ',', '.'); ?></h2>
                            <p class="text-muted small mb-0">*Harga sudah termasuk PPN 11%</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Update deskripsi layanan saat dipilih
        function updateLayananDeskripsi(select) {
            const selectedOption = select.options[select.selectedIndex];
            const deskripsi = selectedOption.getAttribute('data-deskripsi');
            document.getElementById('layananDeskripsi').textContent = deskripsi || 'Tidak ada deskripsi';
            
            // Update harga per km dan biaya dasar di form
            document.getElementById('harga_per_km').value = selectedOption.getAttribute('data-harga') || 0;
            document.getElementById('biaya_dasar').value = selectedOption.getAttribute('data-biaya-dasar') || 0;
        }

        // Validasi form
        (function () {
            'use strict'
            
            // Ambil semua form yang ingin divalidasi
            var forms = document.querySelectorAll('.needs-validation')
            
            // Loop dan cegah pengiriman
            Array.prototype.slice.call(forms).forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    
                    form.classList.add('was-validated')
                }, false)
            })
        })()
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                
                form.classList.add('was-validated')
            }, false)
        })
    })()
    </script>
</body>
</html>
