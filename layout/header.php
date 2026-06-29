<?php

// =========================
// BASE PATH
// =========================
$base_url = "/SismoInk/inventory/";

// =========================
// CONFIG
// =========================
include $_SERVER['DOCUMENT_ROOT'] . $base_url . "config.php";

// =========================
// SESSION
// =========================
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_kampus'])) {

    $first = $conn->query("
    SELECT id_kampus
    FROM kampus
    ORDER BY id_kampus ASC
    LIMIT 1
    ");

    $f = $first->fetch_assoc();

    $_SESSION['id_kampus'] =
        $f['id_kampus'];
}

// =========================
// LOGIN CHECK
// =========================
if (!isset($_SESSION['login'])) {

    header("Location: {$base_url}login.php");
    exit;
}

// =========================
// ACTIVE MENU
// =========================
$current_page = $_SERVER['REQUEST_URI'];

function activeMenu($keyword, $current_page)
{
    return strpos($current_page, $keyword) !== false
        ? 'active-menu'
        : '';
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>SIM Inventory</title>

    <!-- BOOTSTRAP -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- ICON -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            margin: 0;
            padding: 0;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 22px;
        }

        .nav-link {
            border-radius: 10px;
            padding: 8px 14px !important;
            transition: 0.2s;
            margin-right: 5px;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .active-menu {
            background: #0d6efd;
            color: white !important;
        }

        .user-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 6px 12px;
            border-radius: 10px;
            color: white;
            margin-right: 10px;
            font-size: 14px;
        }

        .content-wrapper {
            padding-top: 20px;
            padding-bottom: 30px;
        }

        .dropdown-menu {
            border-radius: 12px;
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            padding: 10px 15px;
        }

        .dropdown-item:hover {
            background: #f1f5ff;
        }

        .kampus-select {
            min-width: 180px;
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <!-- ========================= -->
    <!-- NAVBAR -->
    <!-- ========================= -->

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">

        <div class="container-fluid">

            <!-- LOGO -->
            <a
                class="navbar-brand"
                href="<?= $base_url ?>dashboard.php">

                <i class="bi bi-box-seam"></i>

                SIM Inventory

            </a>

            <!-- MOBILE -->
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMain">

                <span class="navbar-toggler-icon"></span>

            </button>

            <!-- MENU -->
            <div class="collapse navbar-collapse" id="navbarMain">

                <ul class="navbar-nav me-auto">

                    <!-- DASHBOARD -->
                    <li class="nav-item">

                        <a
                            class="nav-link <?= activeMenu('dashboard.php', $current_page) ?>"
                            href="<?= $base_url ?>dashboard.php">

                            <i class="bi bi-speedometer2"></i>

                            Dashboard

                        </a>

                    </li>

                    <!-- TRANSAKSI -->
                    <li class="nav-item">

                        <a
                            class="nav-link <?= activeMenu('transaksi/tambah.php', $current_page) ?>"
                            href="<?= $base_url ?>transaksi/tambah.php">

                            <i class="bi bi-arrow-left-right"></i>

                            Transaksi

                        </a>

                    </li>

                    <!-- LAPORAN -->
                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle <?= activeMenu('laporan', $current_page) ?>"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown">

                            <i class="bi bi-clipboard-data"></i>

                            Laporan

                        </a>

                        <ul class="dropdown-menu">

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= $base_url ?>laporan/stok.php">

                                    <i class="bi bi-stack"></i>

                                    Laporan Stok

                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= $base_url ?>laporan/kartu_stok.php">

                                    <i class="bi bi-journal-text"></i>

                                    Kartu Stok

                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= $base_url ?>laporan/transaksi.php">

                                    <i class="bi bi-arrow-left-right"></i>

                                    Laporan Transaksi

                                </a>

                            </li>

                        </ul>

                    </li>

                    <!-- MASTER -->
                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle <?= activeMenu('master', $current_page) ?>"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown">

                            <i class="bi bi-database"></i>

                            Master

                        </a>

                        <ul class="dropdown-menu">

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= $base_url ?>master/barang.php">

                                    <i class="bi bi-box"></i>

                                    Barang

                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= $base_url ?>master/unit.php">

                                    <i class="bi bi-building"></i>

                                    Unit

                                </a>

                            </li>

                            <li>

                                <a
                                    class="dropdown-item"
                                    href="<?= $base_url ?>master/ruangan.php">

                                    <i class="bi bi-door-open"></i>

                                    Ruangan

                                </a>

                            </li>

                        </ul>

                    </li>

                </ul>

                <!-- FILTER KAMPUS -->
                <form
                    action="<?= $base_url ?>set_kampus.php"
                    method="POST"
                    class="me-3">

                    <select
                        name="id_kampus"
                        class="form-select form-select-sm kampus-select"
                        onchange="this.form.submit()">

                        <?php

                        $qkampus = $conn->query("
                        SELECT *
                        FROM kampus
                        ORDER BY nama_kampus
                        ");

                        while ($k = $qkampus->fetch_assoc()) {

                        ?>

                            <option
                                value="<?= $k['id_kampus'] ?>"

                                <?= (
                                    isset($_SESSION['id_kampus']) &&
                                    $_SESSION['id_kampus'] == $k['id_kampus']
                                )
                                    ? 'selected' : '' ?>>

                                <?= $k['nama_kampus'] ?>

                            </option>

                        <?php } ?>

                    </select>

                </form>

                <!-- USER -->
                <div class="d-flex align-items-center">

                    <div class="user-box">

                        <i class="bi bi-person-circle"></i>

                        <?= $_SESSION['role'] ?>

                    </div>

                    <a
                        href="<?= $base_url ?>logout.php"
                        class="btn btn-danger btn-sm">

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </a>

                </div>

            </div>

        </div>

    </nav>

    <!-- ========================= -->
    <!-- CONTENT -->
    <!-- ========================= -->

    <div class="content-wrapper">

        <!-- BOOTSTRAP JS -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>