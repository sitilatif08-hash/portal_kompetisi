
<?php
$totalLomba = $pdo->query(
    "SELECT COUNT(*) FROM competitions"
)->fetchColumn();

$totalPeserta = $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role='siswa'"
)->fetchColumn();

$totalPenyelenggara = $pdo->query(
    "SELECT COUNT(*) FROM organizers"
)->fetchColumn();

$totalPendaftaran = $pdo->query(
    "SELECT COUNT(*) FROM registrations"
)->fetchColumn();

$berlangsung = $pdo->query(
    "SELECT COUNT(*) FROM competitions
     WHERE status='Aktif'
     AND CURDATE() BETWEEN tanggal_mulai AND tanggal_selesai"
)->fetchColumn();

$segeraBerakhir = $pdo->query(
    "SELECT COUNT(*) FROM competitions
     WHERE status='Aktif'
     AND tanggal_selesai BETWEEN CURDATE()
     AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)"
)->fetchColumn();

$terbaru = $pdo->query(
    "SELECT * FROM competitions
     ORDER BY id DESC LIMIT 5"
)->fetchAll();
?>

<div class="row">

    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= $totalLomba ?></h3>
                <p>Total Kompetisi</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?= $totalPeserta ?></h3>
                <p>Total Siswa</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3><?= $totalPenyelenggara ?></h3>
                <p>Total Penyelenggara</p>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3><?= $totalPendaftaran ?></h3>
                <p>Total Pendaftaran</p>
            </div>
        </div>
    </div>

</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Kompetisi Sedang Berlangsung</h5>
                <h2><?= $berlangsung ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h5>Kompetisi Segera Berakhir</h5>
                <h2><?= $segeraBerakhir ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Kompetisi Terbaru</h3>
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kompetisi</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($terbaru): ?>
                    <?php foreach ($terbaru as $i => $lomba): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= e($lomba['judul']) ?></td>
                        <td><?= e($lomba['tanggal_mulai']) ?></td>
                        <td><?= e($lomba['tanggal_selesai']) ?></td>
                        <td><?= e($lomba['status']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">
                            Belum ada data kompetisi.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
