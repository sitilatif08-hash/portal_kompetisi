
<?php

// Mengambil koneksi database
$pdo = $db->getConnection();

// Daftar pamflet dari folder assets/img2
$daftarGambar = [
    'images.jpg' => 'Lomba Cerdas Cermat',
    'Kompetisi Nasional.jpg' => 'Olimpiade Nasional',
    'OSNK.jpg' => 'Lomba OSNK',
    'SPECTRA.jpg' => 'Lomba SPECTRA',
    'TARI KREASI.jpg' => 'Lomba Tari Kreasi',
    'vidio inspirasi.jpg' => 'Lomba Video Inspirasi',
    'DIOSCORIDES.jpg' => 'Lomba DIOSCORIDES',
    'K3 POSTER COMPETITION.jpg' => 'Lomba POSTER',
    'LOMBA KARYA TULIS ILMIAH.jpg' => 'Lomba LKTI',
    'LOMBA PIDATO.jpg' => 'Lomba PIDATO',
    'NASIONAL INTELLECTUAL ARENA.jpg' => 'Lomba NIA',
    'OLIMFEST.jpg' => 'Lomba OLIMFEST',
    'SBNEF Vol. 10.jpg' => 'Lomba SBNEF',
  
];

$edit = null;

// Mengambil data untuk diedit
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare(
        "SELECT * FROM pengumuman WHERE id = ?"
    );

    $stmt->execute([(int)$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$edit) {
        die("Data pengumuman tidak ditemukan.");
    }
}

// Proses menyimpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int)($_POST['id'] ?? 0);
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isipengumuman'] ?? '');
    $gambar = $_POST['gambar'] ?? '';

    if (
        $judul === '' ||
        $isi === '' ||
        !array_key_exists($gambar, $daftarGambar)
    ) {
        die("Judul, isipengumuman, dan pamflet wajib dipilih.");
    }

    if ($id > 0) {

        $stmt = $pdo->prepare(
            "UPDATE pengumuman
             SET judul = ?, isipengumuman = ?, gambar = ?, waktu = NOW()
             WHERE id = ?"
        );

        $stmt->execute([$judul, $isi, $gambar, $id]);

    } else {

        $stmt = $pdo->prepare(
            "INSERT INTO pengumuman
             (judul, isipengumuman, gambar, waktu)
             VALUES (?, ?, ?, NOW())"
        );

        $stmt->execute([$judul, $isi, $gambar]);
    }

      echo "<script>
    window.location.href = './?page=pengumuman';
    </script>";
    exit;
}

?>

<div class="card">

    <div class="card-header">
        <h3 class="card-title fw-bold">
            <?= $edit ? 'Edit Informasi Lomba' : 'Tambah Informasi Lomba' ?>
        </h3>
    </div>

    <form method="POST">

        <div class="card-body">

            <input type="hidden" name="id"
                   value="<?= htmlspecialchars($edit['id'] ?? '') ?>">

            <div class="mb-3">
                <label class="form-label">Judul Lomba</label>

                <input type="text"
                       name="judul"
                       class="form-control"
                       value="<?= htmlspecialchars($edit['judul'] ?? '') ?>"
                       placeholder="Masukkan judul lomba"
                       required>
            </div>

            <div class="mb-3">
                <label class="form-label">isiPengumuman</label>

                <textarea name="isipengumuman"
                          rows="5"
                          class="form-control"
                          placeholder="Masukkan informasi lomba"
                          required><?= htmlspecialchars($edit['isipengumuman'] ?? '') ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Pamflet Lomba</label>

                <select name="gambar"
                        id="gambar"
                        class="form-select"
                        required>

                    <option value="">-- Pilih Pamflet --</option>

                    <?php foreach ($daftarGambar as $file => $nama): ?>

                        <option value="<?= htmlspecialchars($file) ?>"
                            <?= (($edit['gambar'] ?? '') === $file) ? 'selected' : '' ?>>

                            <?= htmlspecialchars($nama) ?>

                        </option>

                    <?php endforeach; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Pratinjau Pamflet</label>

                <div>
                    <img
                        id="preview"
                        src="<?= !empty($edit['gambar'])
                            ? '../assets/img2/' . rawurlencode($edit['gambar'])
                            : '' ?>"
                        alt="Pratinjau pamflet"
                        style="<?= !empty($edit['gambar'])
                            ? 'width:200px; display:block;'
                            : 'width:200px; display:none;' ?>">
                </div>
            </div>

        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Pengumuman
            </button>

            <a href="./?page=pengumuman"
               class="btn btn-secondary">
                Kembali
            </a>

        </div>

    </form>

</div>

<script>
document.getElementById('gambar').addEventListener('change', function () {

    const preview = document.getElementById('preview');

    if (this.value !== '') {
        preview.src = '../assets/img2/' + encodeURIComponent(this.value);
        preview.style.display = 'block';
    } else {
        preview.style.display = 'none';
    }

});
</script>
