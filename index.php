<?php
ob_start();
require_once __DIR__ . '/../config.php';

// Pastikan session sudah aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Membuat objek database
$db = new Database();

// Periksa apakah pengguna sudah login sebagai admin
if (
    !isset($_SESSION['login']) ||
    $_SESSION['login'] !== true ||
    !isset($_SESSION['role']) ||
    $_SESSION['role'] !== 'admin'
) {
    header("Location: ../index.php");
    exit;
}

// Mengambil halaman yang dipilih
$page = isset($_GET['page']) ? $_GET['page'] : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>KOMPETIQ | Dashboard Admin</title>

    <!-- ADMINLTE -->
    <link rel="stylesheet" href="../assets/css/adminlte.css">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: "Source Sans 3", sans-serif;
        }

        .app-sidebar {
            background-color: #172554 !important;
        }

        .sidebar-brand {
            background-color: #172554 !important;
            color: white !important;
        }

        .brand-text {
            font-weight: 700;
            letter-spacing: 1px;
        }

        .sidebar-menu .nav-link {
            color: #cbd5e1;
            border-radius: 6px;
            margin: 3px 8px;
        }

        .sidebar-menu .nav-link.active {
            background-color: #2563eb !important;
            color: white !important;
        }

        .sidebar-menu .nav-link:hover {
            background-color: #1e40af;
            color: white;
        }

        .menu-icon {
            width: 22px;
            text-align: center;
        }
    </style>

</head>

<body class="layout-fixed sidebar-expand-lg sidebar-open bg-body-tertiary">

<div class="app-wrapper">

    <!-- ================= NAVBAR ================= -->

    <nav class="app-header navbar navbar-expand bg-body">

        <div class="container-fluid">

            <ul class="navbar-nav">

                <!-- TOMBOL SIDEBAR -->
                <li class="nav-item">
                    <a class="nav-link"
                       data-lte-toggle="sidebar"
                       href="#"
                       role="button">

                        <i class="bi bi-list"></i>

                    </a>
                </li>

                <!-- JUDUL NAVBAR -->
                <li class="nav-item d-none d-md-block">
                    <span class="nav-link fw-semibold">
                        Dashboard Admin
                    </span>
                </li>

            </ul>

            <ul class="navbar-nav ms-auto">

                <!-- PROFIL ADMIN -->
                <li class="nav-item">
                    <a href="./?page=profil" class="nav-link">

                        <i class="bi bi-person-circle me-1"></i>
                        Admin

                    </a>
                </li>

                <!-- LOGOUT -->
                <li class="nav-item">
                    <a href="../logout.php" class="nav-link text-danger">

                        <i class="bi bi-box-arrow-right me-1"></i>
                        Logout

                    </a>
                </li>

            </ul>

        </div>

    </nav>


    <!-- ================= SIDEBAR ================= -->

    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <!-- LOGO -->
        <div class="sidebar-brand">

            <span class="brand-text fs-4">
                <i class="bi bi-trophy-fill text-warning"></i>
                KOMPETIQ
            </span>

        </div>

        <div class="sidebar-wrapper">

            <nav class="mt-2">

                <ul class="nav sidebar-menu flex-column"
                    role="menu">

                    <!-- DASHBOARD -->
                    <li class="nav-item">

                        <a href="./"
                           class="nav-link <?= $page == '' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-speedometer2 menu-icon"></i>
                            <p>Dashboard</p>

                        </a>

                    </li>

                    <!-- DATA USER -->
                    <li class="nav-item">

                        <a href="./?page=datauser"
                           class="nav-link <?= $page == 'datauser' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-people menu-icon"></i>
                            <p>Data User</p>

                        </a>

                    </li>

                    <!-- DATA GURU -->
                    <li class="nav-item">

                        <a href="./?page=dataguru"
                           class="nav-link <?= $page == 'dataguru' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-person-workspace menu-icon"></i>
                            <p>Data Guru</p>

                        </a>

                    </li>

                    <!-- DATA SISWA -->
                    <li class="nav-item">

                        <a href="./?page=datasiswa"
                           class="nav-link <?= $page == 'datasiswa' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-mortarboard menu-icon"></i>
                            <p>Data Siswa</p>

                        </a>

                    </li>
                        <!-- INFORMASI LOMBA -->
                        <li class="nav-item">

                            <a href="./?page=pengumuman"
                            class="nav-link <?= $page == 'pengumuman' ? 'active' : '' ?>">

                                <i class="nav-icon bi bi-trophy menu-icon"></i>
                                <p>Informasi Lomba</p>

                            </a>

                        </li>
                
                    <!-- PROFIL ADMIN -->
                    <li class="nav-item">

                        <a href="./?page=profil"
                           class="nav-link <?= $page == 'profil' ? 'active' : '' ?>">

                            <i class="nav-icon bi bi-person-circle menu-icon"></i>
                            <p>Profil Admin</p>

                        </a>

                    </li>

                    <!-- LOGOUT -->
                    <li class="nav-item">

                       <a href="../logout.php" class="nav-link">

                            <i class="nav-icon bi bi-box-arrow-right"></i>
                            <p>Logout</p>
                        </a>

                    </li>

                </ul>

            </nav>

        </div>

    </aside>


    <!-- ================= MAIN CONTENT ================= -->

    <main class="app-main">

        <?php if ($page == ''): ?>

            <!-- HEADER DASHBOARD -->
            <div class="app-content-header">

                <div class="container-fluid">

                    <div class="row">

                        <div class="col-sm-6">
                            <h3 class="fw-bold mb-0">
                                Dashboard
                            </h3>
                        </div>

                        <div class="col-sm-6">

                            <ol class="breadcrumb float-sm-end mb-0">

                                <li class="breadcrumb-item">
                                    <a href="./">Home</a>
                                </li>

                                <li class="breadcrumb-item active">
                                    Dashboard
                                </li>

                            </ol>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ISI DASHBOARD -->
            <div class="app-content">

                <div class="container-fluid">

                    <div class="card mb-0">

                        <!-- JUDUL CARD -->
                        <div class="card-header">

                            <h3 class="card-title fw-bold">

                                <i class="bi bi-info-circle-fill me-2 text-primary"></i>

                                Informasi Sistem KOMPETIQ

                            </h3>

                        </div>


                        <div class="card-body">

                            <p>
                                KOMPETIQ merupakan portal informasi lomba
                                dan kompetisi berbasis website yang menyediakan
                                berbagai informasi perlombaan dari berbagai bidang.
                            </p>

                            <p>
                                Website ini bertujuan untuk memudahkan pengguna
                                dalam menemukan informasi lomba, membantu guru
                                memantau prestasi siswa, serta membantu admin
                                mengelola informasi pada sistem.
                            </p>

                            <hr>

                            <h5 class="fw-bold mb-3">
                                Fitur Utama Sistem
                            </h5>


                            <!-- FITUR -->
                            <div class="row">

                                <!-- INFORMASI LOMBA -->
                                <div class="col-md-4 mb-3">

                                    <div class="border rounded p-3">

                                        <i class="bi bi-search text-primary fs-3"></i>

                                        <h6 class="fw-bold mt-2">
                                            Informasi Lomba
                                        </h6>

                                        <p class="text-muted mb-0">
                                            Menyediakan informasi lomba
                                            dari berbagai bidang.
                                        </p>

                                    </div>

                                </div>


                                <!-- INFORMASI PRESTASI -->
                                <div class="col-md-4 mb-3">

                                    <div class="border rounded p-3">

                                        <i class="bi bi-mortarboard text-primary fs-3"></i>

                                        <h6 class="fw-bold mt-2">
                                            Informasi Prestasi
                                        </h6>

                                        <p class="text-muted mb-0">
                                            Menampilkan informasi prestasi
                                            yang diraih siswa.
                                        </p>

                                    </div>

                                </div>


                                <!-- MANAJEMEN PENGGUNA -->
                                <div class="col-md-4 mb-3">

                                    <div class="border rounded p-3">

                                        <i class="bi bi-people text-primary fs-3"></i>

                                        <h6 class="fw-bold mt-2">
                                            Manajemen Pengguna
                                        </h6>

                                        <p class="text-muted mb-0">
                                            Mengelola data pengguna,
                                            guru, dan siswa.
                                        </p>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        <?php else: ?>

            <!-- HALAMAN LAIN -->
            <?php require_once __DIR__ . '/route.php'; ?>

        <?php endif; ?>

    </main>

    <!-- FOOTER ADMINLTE -->
    <footer class="app-footer">

        <strong>
            Copyright &copy; 2026
            <a href="./" class="text-decoration-none">KOMPETIQ</a>.
        </strong>

        All rights reserved.

        <div class="float-end d-none d-sm-inline">
            Portal Lomba & Kompetisi
        </div>

    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/adminlte.js"></script>

</body>
</html>
