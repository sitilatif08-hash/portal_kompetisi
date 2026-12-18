
<?php
require_once "../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'siswa') {
    header("Location: ../login.php");
    exit;
}

$db = new Database();
$pdo = $db->getConnection();

function aman($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

$stmt = $pdo->query("
    SELECT * FROM pengumuman
    ORDER BY waktu DESC
");

$dataLomba = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Informasi Lomba - KOMPETIQ</title>
    <link rel="stylesheet" href="../assets/css/adminlte.css">
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <span class="navbar-brand fw-bold">KOMPETIQ</span>

            <div class="ms-auto">
                Siswa: <?= aman($_SESSION['nama'] ?? 'Siswa') ?>
                <a href="../logout.php" class="btn btn-danger btn-sm ms-2">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <a href="index.php" class="brand-link">
                <span class="brand-text fw-bold">KOMPETIQ</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="index.php" class="nav-link">
                            <span class="nav-icon">⌂</span>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="informasi_lomba.php" class="nav-link active">
                            <span class="nav-icon">▤</span>
                            <p>Informasi Lomba</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="../logout.php" class="nav-link">
                            <span class="nav-icon">↪</span>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>Informasi Lomba</h3>
                <p>Berbagai informasi kompetisi terbaru dari KOMPETIQ.</p>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <div class="row">

                    <?php if (!empty($dataLomba)): ?>

                        <?php foreach ($dataLomba as $lomba): ?>

                            <div class="col-md-6 col-lg-4 mb-4">

                                <div class="card h-100 shadow-sm">

                                    <?php if (!empty($lomba['gambar'])): ?>
                                        <img
                                            src="../assets/img2/<?= rawurlencode($lomba['gambar']) ?>"
                                            class="card-img-top"
                                            alt="Poster lomba"
                                            style="height:220px; object-fit:contain;"
                                        >
                                    <?php endif; ?>

                                    <div class="card-body">

                                        <h5 class="fw-bold">
                                            <?= aman($lomba['judul']) ?>
                                        </h5>

                                        <p>
                                            <?= nl2br(aman($lomba['isipengumuman'])) ?>
                                        </p>

                                    </div>

                                    <div class="card-footer">
                                        <small class="text-muted">
                                            Dipublikasikan:
                                            <?= aman($lomba['waktu']) ?>
                                        </small>
                                    </div>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="col-12">
                            <div class="alert alert-info">
                                Belum ada informasi lomba yang ditambahkan Admin.
                            </div>
                        </div>

                    <?php endif; ?>

                </div>

            </div>
        </div>

    </main>

    <footer class="app-footer">
        <strong>KOMPETIQ</strong> - Portal Informasi Lomba
    </footer>

</div>

<script src="../assets/js/adminlte.js"></script>

</body>
</html>
