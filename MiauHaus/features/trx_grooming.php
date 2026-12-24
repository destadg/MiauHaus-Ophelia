<?php
require_once 'config.php';

$error = '';
$sukses = '';

// Ambil daftar kucing + pemilik untuk dropdown
$sql_kucing = "
    SELECT k.id_kucing, k.nama AS nama_kucing, k.ras, p.nama AS nama_pemilik
    FROM mst_kucing k
    JOIN mst_pemilik p ON k.id_pemilik = p.id_pemilik
    ORDER BY k.nama ASC
";
$res_kucing = mysqli_query($conn, $sql_kucing);
$daftar_kucing = [];
if ($res_kucing) {
    while ($row = mysqli_fetch_assoc($res_kucing)) {
        $daftar_kucing[(int)$row['id_kucing']] = $row;
    }
}

// Tarif dasar per paket (disesuaikan dengan ras)
function hitung_tarif_dasar(string $paket, string $ras, int $jumlah_kucing): float
{
    $ras_lower = strtolower(trim($ras));
    $is_ras_besar = in_array($ras_lower, ['persia', 'british sh', 'maine coon', 'ragdoll'], true);

    $tarif = match ($paket) {
        'Basic'            => $is_ras_besar ? 85000.0 : 65000.0,
        'Full Grooming'    => $is_ras_besar ? 140000.0 : 110000.0,
        'Full + Anti-Kutu' => $is_ras_besar ? 175000.0 : 140000.0,
        default            => 0.0,
    };

    return $tarif * $jumlah_kucing;
}

// Nilai default form
$id_kucing_dipilih = isset($_POST['id_kucing']) ? (int)$_POST['id_kucing'] : 0;
$tgl_masuk_input   = $_POST['tgl_masuk'] ?? date('Y-m-d');
$paket_dipilih     = $_POST['paket'] ?? 'Basic';
$jumlah_kucing     = isset($_POST['jumlah_kucing']) ? (int)$_POST['jumlah_kucing'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($daftar_kucing[$id_kucing_dipilih])) {
        $error = 'Pilih data kucing yang valid terlebih dahulu.';
    }

    $dt = DateTime::createFromFormat('Y-m-d', $tgl_masuk_input);
    $tanggal_valid = $dt && $dt->format('Y-m-d') === $tgl_masuk_input;
    if ($error === '' && !$tanggal_valid) {
        $error = 'Tanggal masuk wajib diisi dengan format yang valid.';
    }

    $paket_valid = ['Basic', 'Full Grooming', 'Full + Anti-Kutu'];
    if ($error === '' && !in_array($paket_dipilih, $paket_valid, true)) {
        $error = 'Paket layanan tidak dikenali.';
    }
    if ($error === '' && $jumlah_kucing < 1) {
        $error = 'Jumlah kucing minimal 1.';
    }

    if ($error === '') {
        $ras_kucing  = $daftar_kucing[$id_kucing_dipilih]['ras'];
        $biaya_paket = hitung_tarif_dasar($paket_dipilih, $ras_kucing, $jumlah_kucing);

        // Diskon 10% jika jumlah_kucing >= 2 ATAU paket Full + Anti-Kutu (tidak dobel)
        $dapat_diskon = ($jumlah_kucing >= 2) || ($paket_dipilih === 'Full + Anti-Kutu');
        $diskon       = $dapat_diskon ? round($biaya_paket * 0.10, 2) : 0.00;
        $total_bayar  = round($biaya_paket - $diskon, 2);
        $status       = 'Antre';

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO trx_grooming
                (id_kucing, tgl_masuk, paket, jumlah_kucing, biaya_paket, diskon, total_bayar, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                'issiddds',
                $id_kucing_dipilih,
                $tgl_masuk_input,
                $paket_dipilih,
                $jumlah_kucing,
                $biaya_paket,
                $diskon,
                $total_bayar,
                $status
            );

            if (mysqli_stmt_execute($stmt)) {
                $id_trx_baru = mysqli_insert_id($conn);
                $sukses = sprintf(
                    'Transaksi #%d tersimpan. Biaya: Rp %s | Diskon: Rp %s | Total Bayar: Rp %s',
                    $id_trx_baru,
                    number_format($biaya_paket, 0, ',', '.'),
                    number_format($diskon, 0, ',', '.'),
                    number_format($total_bayar, 0, ',', '.')
                );
            } else {
                $error = 'Gagal menyimpan transaksi: ' . mysqli_stmt_error($stmt);
            }
            mysqli_stmt_close($stmt);
        } else {
            $error = 'Gagal menyiapkan query: ' . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Transaksi Grooming - MiauHaus</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 32px auto; padding: 0 16px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-weight: bold; margin-bottom: 6px; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        .actions { display: flex; gap: 10px; margin-top: 20px; }
        button, .btn-back { padding: 10px 16px; text-decoration: none; border: 1px solid #333; cursor: pointer; }
        .btn-back { background: #f3f3f3; color: #111; }
        .btn-save { background: #1f6feb; color: #fff; border-color: #1f6feb; }
        .alert-error { background: #fde8e8; color: #9b1c1c; padding: 10px; margin-bottom: 14px; }
        .alert-ok { background: #def7ec; color: #03543f; padding: 10px; margin-bottom: 14px; }
        .note { font-size: 13px; color: #555; margin-top: 12px; }
    </style>
</head>
<body>
    <h2>Form Transaksi Grooming — MiauHaus</h2>

    <?php if ($error !== ''): ?>
        <div class="alert-error"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <?php if ($sukses !== ''): ?>
        <div class="alert-ok"><?= htmlspecialchars($sukses, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="field">
            <label for="id_kucing">Kucing (Pemilik)</label>
            <select name="id_kucing" id="id_kucing" required>
                <option value="">-- Pilih Kucing --</option>
                <?php foreach ($daftar_kucing as $id => $k): ?>
                    <option value="<?= $id ?>" <?= $id_kucing_dipilih === $id ? 'selected' : '' ?>>
                        <?= htmlspecialchars($k['nama_kucing'] . ' (' . $k['ras'] . ') - ' . $k['nama_pemilik'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="tgl_masuk">Tanggal Masuk</label>
            <input type="date" name="tgl_masuk" id="tgl_masuk" value="<?= htmlspecialchars($tgl_masuk_input, ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="field">
            <label for="paket">Paket Layanan</label>
            <select name="paket" id="paket" required>
                <?php foreach (['Basic', 'Full Grooming', 'Full + Anti-Kutu'] as $pkt): ?>
                    <option value="<?= $pkt ?>" <?= $paket_dipilih === $pkt ? 'selected' : '' ?>>
                        <?= $pkt ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="field">
            <label for="jumlah_kucing">Jumlah Kucing</label>
            <input type="number" name="jumlah_kucing" id="jumlah_kucing" min="1" value="<?= (int)$jumlah_kucing ?>" required>
        </div>

        <div class="actions">
            <a class="btn-back" href="daftar_transaksi.php">Kembali</a>
            <button class="btn-save" type="submit">Simpan Transaksi</button>
        </div>
    </form>

    <p class="note">
        Aturan diskon: otomatis 10% (tidak dobel) jika <strong>jumlah kucing ≥ 2</strong> atau memilih paket <strong>Full + Anti-Kutu</strong>.
    </p>
</body>
</html>