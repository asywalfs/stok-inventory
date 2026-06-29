<?php
include 'auth.php';
include 'config.php';
include 'layout/header.php';

$id_kampus = $_SESSION['id_kampus'];

// ==========================
// INFO KAMPUS
// ==========================
$kampus = $conn->query("
SELECT *
FROM kampus
WHERE id_kampus='$id_kampus'
")->fetch_assoc();

// ==========================
// SUMMARY
// ==========================

// total barang
$total_barang = $conn->query("

SELECT COUNT(*) as total

FROM stok s

JOIN unit u
ON s.id_unit=u.id_unit

WHERE u.id_kampus='$id_kampus'

")->fetch_assoc()['total'];

// total stok
$total_stok = $conn->query("

SELECT SUM(stok) as total

FROM stok s

JOIN unit u
ON s.id_unit=u.id_unit

WHERE u.id_kampus='$id_kampus'

")->fetch_assoc()['total'] ?? 0;

// total transaksi
$total_transaksi = $conn->query("

SELECT COUNT(*) as total

FROM transaksi t

LEFT JOIN unit ua
ON t.unit_asal=ua.id_unit

LEFT JOIN unit ut
ON t.unit_tujuan=ut.id_unit

WHERE 
ua.id_kampus='$id_kampus'
OR
ut.id_kampus='$id_kampus'

")->fetch_assoc()['total'];

// total unit
$total_unit = $conn->query("

SELECT COUNT(*) as total

FROM unit

WHERE id_kampus='$id_kampus'

")->fetch_assoc()['total'];

// stok menipis
$stok_minim = $conn->query("

SELECT COUNT(*) as total

FROM stok s

JOIN unit u
ON s.id_unit=u.id_unit

WHERE 
u.id_kampus='$id_kampus'
AND s.stok <= 5

")->fetch_assoc()['total'];

?>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
    rel="stylesheet">

<style>
    html,
    body {

        background: #f6f8fb;

        overflow: auto;

    }

    /* WRAPPER */

    .dashboard-wrapper {

        max-width: 1200px;

        margin: auto;

        padding-bottom: 20px;

    }

    /* CARD */

    .dashboard-card {

        border: none;

        border-radius: 18px;

        background: white;

        box-shadow:
            0 2px 10px rgba(0, 0, 0, .08);

        overflow: hidden;

    }

    .dashboard-card:hover {

        transform: translateY(-2px);

        transition: .2s;

    }

    /* CARD ICON */

    .card-icon {

        width: 58px;

        height: 58px;

        border-radius: 14px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: white;

        font-size: 24px;

    }

    .bg-barang {
        background: #0d6efd;
    }

    .bg-stok {
        background: #198754;
    }

    .bg-transaksi {
        background: #fd7e14;
    }

    .bg-unit {
        background: #6f42c1;
    }

    /* INFO */

    .info-small {

        font-size: 12px;

        color: #777;

    }

    .badge-kampus {

        background: #0d6efd;

        color: white;

        padding: 8px 14px;

        border-radius: 10px;

    }

    /* TRANSAKSI */

    .transaksi-wrapper {

        height:
            clamp(260px,
                45vh,
                500px);

        overflow: auto;

    }

    .transaksi-item {

        padding: 12px;

        border-bottom: 1px solid #eee;

    }

    /* STOK MENIPIS */

    .stok-wrapper {

        height:
            clamp(180px,
                25vh,
                260px);

        overflow: auto;

    }

    /* STOK TERBARU */

    .stok-terbaru {

        height:
            clamp(220px,
                28vh,
                300px);

        overflow: auto;

    }

    /* QUICK */

    .quick-grid {

        display: grid;

        grid-template-columns:

            1fr 1fr;

        gap: 10px;

    }

    .quick-grid .btn {

        height: 55px;

    }

    /* SCROLL */

    .scroll-card {

        overflow-y: auto;

        overflow-x: hidden;

    }

    .scroll-card::-webkit-scrollbar {

        width: 5px;

    }

    .scroll-card::-webkit-scrollbar-thumb {

        background: #ccc;

        border-radius: 20px;

    }

    /* RESPONSIVE */

    @media(max-width:992px) {

        .dashboard-wrapper {

            max-width: 100%;

        }

        .transaksi-wrapper,

        .stok-wrapper,

        .stok-terbaru {

            height: auto;

            max-height: 350px;

        }

        .quick-grid {

            grid-template-columns: 1fr;

        }

    }
</style>

<div class="container mt-3 dashboard-wrapper">

    <!-- ========================= -->
    <!-- HEADER -->
    <!-- ========================= -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h3 class="mb-1">
                Dashboard Inventory
            </h3>

            <div class="info-small">
                Monitoring stok & transaksi inventory
            </div>

        </div>

        <div class="d-flex align-items-center gap-2">

            <div class="badge-kampus">

                <i class="bi bi-building"></i>

                <?= $kampus['nama_kampus'] ?>

            </div>

            <a
                href="transaksi/tambah.php"
                class="btn btn-primary">

                <i class="bi bi-plus-circle"></i>

                Transaksi Baru

            </a>

        </div>

    </div>

    <!-- ========================= -->
    <!-- SUMMARY -->
    <!-- ========================= -->

    <div class="row mb-3">

        <div class="col-md-3 mb-3">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="info-small">
                                Total Barang
                            </div>

                            <h3>
                                <?= number_format($total_barang) ?>
                            </h3>

                        </div>

                        <div class="card-icon bg-barang">
                            <i class="bi bi-box-seam"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="info-small">
                                Total Stok
                            </div>

                            <h3>
                                <?= number_format($total_stok) ?>
                            </h3>

                        </div>

                        <div class="card-icon bg-stok">
                            <i class="bi bi-stack"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="info-small">
                                Total Transaksi
                            </div>

                            <h3>
                                <?= number_format($total_transaksi) ?>
                            </h3>

                        </div>

                        <div class="card-icon bg-transaksi">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="card dashboard-card">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <div class="info-small">
                                Total Unit
                            </div>

                            <h3>
                                <?= number_format($total_unit) ?>
                            </h3>

                        </div>

                        <div class="card-icon bg-unit">
                            <i class="bi bi-building"></i>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- ========================= -->
    <!-- CONTENT -->
    <!-- ========================= -->

    <div
        class="row flex-grow-1"
        style="min-height:0;">

        <!-- KIRI -->
        <div class="col-md-7 mb-3 d-flex flex-column">

            <!-- TRANSAKSI -->
            <div
                class="card dashboard-card"
                style="
height:100%;
max-height:600px;
display:flex;
flex-direction:column;
"
                display:flex;flex-direction:column; ">

                <div class=" card-header bg-white">

                <b>
                    Transaksi Terbaru
                </b>

            </div>

            <div
                class="card-body scroll-card"
                style="
flex:1;
min-height:0;
">

                <?php

                $q = $conn->query("

SELECT 
    t.*,
    ua.id_kampus

FROM transaksi t

LEFT JOIN unit ua
ON t.unit_asal=ua.id_unit

LEFT JOIN unit ut
ON t.unit_tujuan=ut.id_unit

WHERE 
ua.id_kampus='$id_kampus'
OR
ut.id_kampus='$id_kampus'

ORDER BY t.tanggal DESC,
t.id_transaksi DESC

LIMIT 15

");

                while ($d = $q->fetch_assoc()) {

                    $badge = '';

                    if ($d['tipe'] == 'Masuk') {
                        $badge = 'bg-success';
                    } elseif ($d['tipe'] == 'Keluar') {
                        $badge = 'bg-danger';
                    } else {
                        $badge = 'bg-primary';
                    }

                ?>

                    <div class="transaksi-item">

                        <div class="d-flex justify-content-between">

                            <div>

                                <div>
                                    <b>
                                        <?= $d['id_transaksi'] ?>
                                    </b>
                                </div>

                                <div class="info-small">

                                    <?= date(
                                        'd M Y',
                                        strtotime($d['tanggal'])
                                    ) ?>

                                </div>

                            </div>

                            <div>

                                <span class="badge <?= $badge ?>">

                                    <?= $d['tipe'] ?>

                                </span>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

    <!-- KANAN -->
    <div class="col-md-5 d-flex flex-column">

        <!-- STOK MENIPIS -->
        <div class="card dashboard-card mb-3">

            <div class="card-header bg-white">

                <div class="d-flex justify-content-between align-items-center">

                    <b>
                        Stok Menipis
                    </b>

                    <span class="stok-warning">

                        <?= $stok_minim ?>

                        Warning

                    </span>

                </div>

            </div>

            <div
                class="card-body scroll-card"
                style="
                    max-height:220px;
                ">

                <?php

                $q = $conn->query("

SELECT 
    s.stok,
    b.nama_barang,
    b.merk,
    b.tipe,
    b.satuan

FROM stok s

JOIN barang b
ON s.id_barang=b.id_barang

JOIN unit u
ON s.id_unit=u.id_unit

WHERE 
u.id_kampus='$id_kampus'
AND s.stok <= 5

ORDER BY s.stok ASC

LIMIT 10

");

                if ($q->num_rows == 0) {

                    echo "
<div class='text-success'>
Semua stok aman
</div>
";
                }

                while ($d = $q->fetch_assoc()) {

                ?>

                    <div class="d-flex justify-content-between mb-3">

                        <div>

                            <div>
                                <b>
                                    <?= $d['nama_barang'] ?>
                                </b>
                            </div>

                            <div class="info-small">

                                <?= $d['merk'] ?>

                                <?= !empty($d['tipe'])
                                    ? '| ' . $d['tipe']
                                    : '' ?>

                            </div>

                        </div>

                        <div>

                            <b>

                                <?= $d['stok'] ?>

                                <?= $d['satuan'] ?>

                            </b>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

        <!-- QUICK MENU -->
        <div class="card dashboard-card">

            <div class="card-header bg-white">

                <b>
                    Quick Menu
                </b>

            </div>

            <div class="card-body">

                <div class="quick-grid">

                    <a
                        href="master/barang.php"
                        class="btn btn-outline-primary quick-btn">

                        <i class="bi bi-box"></i>

                        Master Barang

                    </a>

                    <a
                        href="master/unit.php"
                        class="btn btn-outline-success">

                        <i class="bi bi-building"></i>

                        Master Unit

                    </a>

                    <a
                        href="master/ruangan.php"
                        class="btn btn-outline-primary quick-btn">

                        <i class="bi bi-door-open"></i>

                        Master Ruangan

                    </a>

                    <a
                        href="master/kampus.php"
                        class="btn btn-outline-info quick-btn">

                        <i class="bi bi-bank"></i>

                        Master Kampus

                    </a>

                    <a
                        href="transaksi/tambah.php"
                        class="btn btn-outline-dark quick-btn">

                        <i class="bi bi-plus-circle"></i>

                        Input Transaksi

                    </a>

                    <a
                        href="laporan/stok.php"
                        class="btn btn-outline-warning quick-btn">

                        <i class="bi bi-stack"></i>

                        Laporan Stok

                    </a>

                    <a
                        href="laporan/transaksi.php"
                        class="btn btn-outline-danger quick-btn">

                        <i class="bi bi-arrow-left-right"></i>

                        Laporan Transaksi

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- STOK TERBARU -->
<div class="card dashboard-card mt-3"
    style="
margin-top:14px;
height:260px;
display:flex;
flex-direction:column;
">

    <div class=" card-header bg-white">

        <b>
            Stok Terbaru
        </b>

    </div>

    <div
        class="table-responsive scroll-card"
        style="
height:100%;
">

        <table class="table table-hover mb-0">

            <thead>

                <tr>

                    <th>Barang</th>
                    <th>Unit</th>
                    <th>Stok</th>

                </tr>

            </thead>

            <tbody>

                <?php

                $q = $conn->query("

SELECT 
    s.stok,

    b.nama_barang,
    b.merk,
    b.tipe,
    b.satuan,

    u.nama_unit

FROM stok s

JOIN barang b
ON s.id_barang=b.id_barang

JOIN unit u
ON s.id_unit=u.id_unit

WHERE u.id_kampus='$id_kampus'

ORDER BY s.stok ASC

LIMIT 10

");

                while ($d = $q->fetch_assoc()) {

                ?>

                    <tr>

                        <td>

                            <div>

                                <b>

                                    <?= $d['nama_barang'] ?>

                                </b>

                            </div>

                            <div class="small text-muted">

                                <?= $d['merk'] ?>

                                <?= !empty($d['tipe'])
                                    ? '| ' . $d['tipe']
                                    : '' ?>

                            </div>

                        </td>

                        <td>

                            <?= $d['nama_unit'] ?>

                        </td>

                        <td>

                            <b>

                                <?= number_format($d['stok']) ?>

                                <?= $d['satuan'] ?>

                            </b>

                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</div>