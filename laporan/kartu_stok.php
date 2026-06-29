<?php

include '../layout/header.php';
include '../helpers/kampus.php';

?>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
    rel="stylesheet">

<style>
    .card-kartu {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .search-box {
        border-radius: 30px;
    }

    .badge-kampus {
        background: #0d6efd;
        color: white;
        font-size: 14px;
        padding: 8px 14px;
        border-radius: 10px;
    }

    .info-text {
        font-size: 13px;
        color: #666;
    }

    .badge-masuk {
        background: #198754;
        color: white;
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 12px;
    }

    .badge-keluar {
        background: #dc3545;
        color: white;
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 12px;
    }

    .badge-transfer {
        background: #0d6efd;
        color: white;
        padding: 5px 10px;
        border-radius: 10px;
        font-size: 12px;
    }
</style>

<div class="container mt-3">

    <?php

    $kampus = $conn->query("
    SELECT *
    FROM kampus
    WHERE id_kampus='$id_kampus'
    ")->fetch_assoc();

    ?>

    <!-- ========================= -->
    <!-- HEADER -->
    <!-- ========================= -->

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="mb-0">
                Kartu Stok
            </h4>

            <div class="info-text">
                Histori mutasi stok barang
            </div>

        </div>

        <div class="badge-kampus">

            <i class="bi bi-building"></i>

            <?= $kampus['nama_kampus'] ?>

        </div>

    </div>

    <!-- ========================= -->
    <!-- FILTER -->
    <!-- ========================= -->

    <div class="card card-kartu p-3 mb-4">

        <form method="GET" id="formFilter">

            <div class="row">

                <!-- BARANG -->
                <div class="col-md-3">

                    <label>Barang</label>

                    <select
                        name="barang"
                        class="form-control">

                        <option value="">
                            Semua Barang
                        </option>

                        <?php

                        $qBarang = $conn->query("

                        SELECT *
                        FROM barang
                        ORDER BY nama_barang

                        ");

                        while ($b = $qBarang->fetch_assoc()) {

                            $selected = '';

                            if (
                                isset($_GET['barang'])
                                &&
                                $_GET['barang'] == $b['id_barang']
                            ) {

                                $selected = 'selected';
                            }

                        ?>

                            <option
                                value="<?= $b['id_barang'] ?>"
                                <?= $selected ?>>

                                <?= $b['nama_barang'] ?>

                                <?= !empty($b['merk'])
                                    ? '| ' . $b['merk']
                                    : '' ?>

                                <?= !empty($b['tipe'])
                                    ? '| ' . $b['tipe']
                                    : '' ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- UNIT -->
                <div class="col-md-3">

                    <label>Unit</label>

                    <select
                        name="unit"
                        class="form-control">

                        <option value="">
                            Semua Unit
                        </option>

                        <?php

                        $qUnit = $conn->query("

                        SELECT *
                        FROM unit

                        WHERE id_kampus='$id_kampus'

                        ORDER BY nama_unit

                        ");

                        while ($u = $qUnit->fetch_assoc()) {

                            $selected = '';

                            if (
                                isset($_GET['unit'])
                                &&
                                $_GET['unit'] == $u['id_unit']
                            ) {

                                $selected = 'selected';
                            }

                        ?>

                            <option
                                value="<?= $u['id_unit'] ?>"
                                <?= $selected ?>>

                                <?= $u['nama_unit'] ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- DARI -->
                <div class="col-md-2">

                    <label>Dari</label>

                    <input
                        type="date"
                        name="dari"
                        class="form-control"
                        value="<?= $_GET['dari'] ?? '' ?>">

                </div>

                <!-- SAMPAI -->
                <div class="col-md-2">

                    <label>Sampai</label>

                    <input
                        type="date"
                        name="sampai"
                        class="form-control"
                        value="<?= $_GET['sampai'] ?? '' ?>">

                </div>

                <!-- EXPORT -->
                <div class="col-md-2 d-flex align-items-end">

                    <a

                        href="export_kartu_stok.php?

barang=<?= $_GET['barang'] ?? '' ?>

&unit=<?= $_GET['unit'] ?? '' ?>

&dari=<?= $_GET['dari'] ?? '' ?>

&sampai=<?= $_GET['sampai'] ?? '' ?>

"

                        class="btn btn-success w-100">

                        <i class="bi bi-file-earmark-excel"></i>

                        Export

                    </a>

                </div>

            </div>

        </form>

    </div>

    <?php

    // ==========================
    // FILTER QUERY
    // ==========================
    $where = [];

    $where[] = "

    (
        ua.id_kampus='$id_kampus'
        OR
        ut.id_kampus='$id_kampus'
    )

    ";

    // BARANG
    if (!empty($_GET['barang'])) {

        $id_barang = (int)$_GET['barang'];

        $where[] = "
        td.id_barang='$id_barang'
        ";
    }

    // UNIT
    if (!empty($_GET['unit'])) {

        $id_unit = (int)$_GET['unit'];

        $where[] = "

        (
            t.unit_asal='$id_unit'
            OR
            t.unit_tujuan='$id_unit'
        )

        ";
    }

    // DARI
    if (!empty($_GET['dari'])) {

        $dari = $_GET['dari'];

        $where[] = "
        DATE(t.tanggal) >= '$dari'
        ";
    }

    // SAMPAI
    if (!empty($_GET['sampai'])) {

        $sampai = $_GET['sampai'];

        $where[] = "
        DATE(t.tanggal) <= '$sampai'
        ";
    }

    $whereSQL = implode(
        ' AND ',
        $where
    );

    ?>

    <!-- ========================= -->
    <!-- TABLE -->
    <!-- ========================= -->

    <div class="card card-kartu">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Tanggal</th>
                        <th>Transaksi</th>
                        <th>Barang</th>
                        <th>Qty</th>
                        <th>Asal</th>
                        <th>Tujuan</th>
                        <th>Ruangan</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $q = $conn->query("

                    SELECT 

                        t.*,

                        td.jumlah,

                        b.nama_barang,
                        b.merk,
                        b.tipe as tipe_barang,
                        b.satuan,

                        ua.nama_unit as unit_asal_nama,
                        ut.nama_unit as unit_tujuan_nama,

                        r.nama_ruangan

                    FROM transaksi t

                    LEFT JOIN transaksi_detail td
                    ON t.id_transaksi=td.id_transaksi

                    LEFT JOIN barang b
                    ON td.id_barang=b.id_barang

                    LEFT JOIN unit ua
                    ON t.unit_asal=ua.id_unit

                    LEFT JOIN unit ut
                    ON t.unit_tujuan=ut.id_unit

                    LEFT JOIN ruangan r
                    ON t.ruangan=r.id_ruangan

                    WHERE $whereSQL

                    ORDER BY
                    t.tanggal DESC,
                    t.id_transaksi DESC

                    ");

                    while ($d = $q->fetch_assoc()) {

                        $badge = '';

                        if ($d['tipe'] == 'Masuk') {

                            $badge = 'badge-masuk';
                        } elseif ($d['tipe'] == 'Keluar') {

                            $badge = 'badge-keluar';
                        } else {

                            $badge = 'badge-transfer';
                        }

                    ?>

                        <tr>

                            <td>

                                <?= date(
                                    'd M Y',
                                    strtotime($d['tanggal'])
                                ) ?>

                            </td>

                            <td>

                                <div>

                                    <b>

                                        <?= $d['id_transaksi'] ?>

                                    </b>

                                </div>

                                <div class="<?= $badge ?> mt-1">

                                    <?= $d['tipe'] ?>

                                </div>

                            </td>

                            <td>

                                <div>

                                    <b>

                                        <?= $d['nama_barang'] ?>

                                    </b>

                                </div>

                                <div class="info-text">

                                    <?= $d['merk'] ?>

                                    <?= !empty($d['tipe_barang'])
                                        ? '| ' . $d['tipe_barang']
                                        : '' ?>

                                </div>

                            </td>

                            <td>

                                <b>

                                    <?= number_format($d['jumlah']) ?>

                                    <?= $d['satuan'] ?>

                                </b>

                            </td>

                            <td>

                                <?= $d['unit_asal_nama'] ?>

                            </td>

                            <td>

                                <?= $d['unit_tujuan_nama'] ?>

                            </td>

                            <td>

                                <?= $d['nama_ruangan'] ?>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    // ==========================
    // AUTO FILTER
    // ==========================
    document
        .querySelectorAll(
            '#formFilter input, #formFilter select'
        )
        .forEach(el => {

            el.addEventListener('change', function() {

                document
                    .getElementById('formFilter')
                    .submit();

            });

        });
</script>