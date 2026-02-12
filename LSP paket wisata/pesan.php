<?php
include 'data.php';

// Ambil input dari form
$pilwisata = $_POST['pilwisata'] ?? 0;
if (!isset($wisata[$pilwisata])) $pilwisata = 0;

//inputan dari halaman form
$nama = $_POST['nama'] ?? '';
$no_identitas = $_POST['no_identitas'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$penumpang = (int)($_POST['penumpang'] ?? 0);
$ruangan = $_POST['ruangan'] ?? '';

// Layanan tambahan
$dokumentasi = isset($_POST['dokumentasi']) ? "Ya" : "Tidak";
$asuransi = isset($_POST['asuransi']) ? "Ya" : "Tidak";
$antarjemput = isset($_POST['antarjemput']) ? "Ya" : "Tidak";

$pilharga = $wisata[$pilwisata][2];

// Biaya ruangan
$biayaruangan = 0;
if ($ruangan == 'Reguler') $biayaruangan = 150000;
elseif ($ruangan == 'Premium') $biayaruangan = 200000;
elseif ($ruangan == 'VIP') $biayaruangan = 250000;

// Biaya layanan tambahan
$biayalayanan = 0;
if ($dokumentasi == "Ya") $biayalayanan += 500000;
if ($asuransi == "Ya") $biayalayanan += 300000;
if ($antarjemput == "Ya") $biayalayanan += 400000;

$hargatotal = 0;
$error = "";

// Hitung total (bisa untuk tombol hitung atau simpan)
if (isset($_POST['hitungtotal']) || isset($_POST['simpan'])) {
    if (!preg_match('/^[0-9]{16}$/', $no_identitas)) {
        $error = "No identitas harus terdiri dari 16 digit angka.";
    } elseif ($penumpang < 1) {
        $error = "Jumlah penumpang harus lebih dari 0.";
    } else {
        $hargatotal = ($pilharga * $penumpang) + $biayaruangan + $biayalayanan;
        //jika penumpang >= 10 maka gratis 1
        if ($penumpang >= 10) {
            $hargatotal -= $pilharga;
        }
        else if ($penumpang > 5) 
            $hargatotal *= 0.9; // diskon 10%
    }
}

// Ringkasan pemesanan & alert simpan
$ringkasan = [];
$alert_simpan = "";
if (isset($_POST['simpan']) && !$error) {
    $ringkasan['Nama'] = $nama;
    $ringkasan['No Identitas'] = $no_identitas;
    $ringkasan['Tanggal Keberangkatan'] = $tanggal;
    $ringkasan['Paket Wisata'] = $wisata[$pilwisata][1];
    $ringkasan['Jenis Ruangan'] = $ruangan;
    $ringkasan['Jumlah Penumpang'] = $penumpang;
    $ringkasan['Dokumentasi'] = $dokumentasi;
    $ringkasan['Asuransi'] = $asuransi;
    $ringkasan['Antar Jemput'] = $antarjemput;
    $ringkasan['Total Bayar'] = 'Rp ' . number_format($hargatotal,0,',','.');

    $alert_simpan = "DATA TRANSAKSI\n";
    foreach($ringkasan as $key => $value){
        $alert_simpan .= "$key : $value\n";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Halaman Pemesanan</title>
</head>
<body>
<div class="container mt-5">
    <div class="card bg-secondary-subtle">
        <div class="card-header">Detail Transaksi</div>
        <div class="card-body">
            <form method="POST">
                <!-- Nama -->
                <div class="mb-3">
                    <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap"
                    value="<?= htmlspecialchars($nama) ?>" required>
                </div>

                <!-- No Identitas -->
                <div class="mb-3">
                    <label class="form-label">No Identitas</label>
                    <input type="text" class="form-control" name="no_identitas" maxlength="16" minlength="16"
                    pattern="[0-9]{16}" title="No identitas harus 16 digit angka"
                    value="<?= htmlspecialchars($no_identitas) ?>" required>
                </div>

                <!-- Paket Wisata -->
                <select class="form-select mb-3" name="pilwisata" onchange="this.form.submit()">
                    <?php foreach ($wisata as $index => $tampil): ?>
                        <option value="<?= $index ?>" <?= ($index == $pilwisata) ? 'selected' : '' ?>>
                            <?= $tampil[1] ?> - Rp <?= number_format($tampil[2],0,',','.') ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <!-- Jenis Ruangan -->
                <div class="mb-3">
                    <label>Jenis Ruangan</label><br>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="ruangan" value="Reguler" <?= $ruangan=='Reguler'?'checked':'' ?> required>
                        <label class="form-check-label">Reguler</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="ruangan" value="Premium" <?= $ruangan=='Premium'?'checked':'' ?>>
                        <label class="form-check-label">Premium</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="ruangan" value="VIP" <?= $ruangan=='VIP'?'checked':'' ?>>
                        <label class="form-check-label">VIP</label>
                    </div>
                </div>

                <!-- Jumlah Penumpang -->
                <div class="mb-3">
                    <input type="number" class="form-control" name="penumpang" placeholder="Jumlah peserta" min="1"
                    value="<?= htmlspecialchars($penumpang) ?>" required>
                </div>

                <!-- Tanggal -->
                <div class="mb-3">
                    <input type="date" class="form-control" name="tanggal" value="<?= htmlspecialchars($tanggal) ?>" required>
                </div>

                <!-- Layanan Tambahan -->
                <div class="mb-3">
                    <label>Tambahan Layanan</label><br>
                    <label><input type="checkbox" name="dokumentasi" <?= $dokumentasi=="Ya"?'checked':'' ?>> Dokumentasi Rp. 500.000</label><br>
                    <label><input type="checkbox" name="asuransi" <?= $asuransi=="Ya"?'checked':'' ?>> Asuransi Rp. 300.000</label><br>
                    <label><input type="checkbox" name="antarjemput" <?= $antarjemput=="Ya"?'checked':'' ?>> Antar Jemput Rp. 400.000</label>
                </div>

                <!-- Total Bayar -->
                <div class="mb-3">
                    <label class="form-label fw-bold">Total Bayar</label>
                    <input type="text" class="form-control fw-bold text-success" 
                    value="<?= $hargatotal ? 'Rp ' . number_format($hargatotal,0,',','.') : '' ?>" readonly>
                </div>

                <!-- Tombol -->
                <button type="submit" name="hitungtotal" class="btn btn-primary">Hitung Total</button>
                <button type="submit" name="simpan" class="btn btn-success">Simpan</button>
            </form>

            <!-- Error -->
            <?php if($error): ?>
                <div class="alert alert-danger mt-3"><?= $error ?></div>
            <?php endif; ?>

            <!-- Ringkasan -->
            <?php if(!empty($ringkasan)): ?>
                <h5 class="mt-4">Ringkasan Pemesanan</h5>
                <ul class="list-group">
                    <?php foreach($ringkasan as $key => $value): ?>
                        <li class="list-group-item"><strong><?= $key ?>:</strong> <?= $value ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

        </div>
    </div>
</div>


</body>
</html>
