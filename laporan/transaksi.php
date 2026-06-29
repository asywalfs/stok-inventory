<?php

include '../layout/header.php';
include '../config.php';
include '../helpers/kampus.php';

?>
<?php if (isset($_GET['success'])) { ?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: 'Transaksi berhasil disimpan',
                timer: 2000,
                showConfirmButton: false
            });

        });
    </script>

<?php } ?>
<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
    rel="stylesheet">

<style>
    .card-transaksi {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: 0.2s;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-transaksi:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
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
    }

    .badge-keluar {
        background: #dc3545;
    }

    .badge-transfer {
        background: #0d6efd;
    }

    .detail-box {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 8px;
        font-size: 13px;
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
                Laporan Transaksi
            </h4>

            <div class="info-text">
                Riwayat transaksi inventory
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

    <div class="card card-transaksi p-3 mb-4">

        <div class="row">

            <!-- SEARCH -->
            <div class="col-md-4">

                <label>Cari</label>

                <input
                    type="text"
                    id="searchTransaksi"
                    class="form-control search-box"
                    placeholder="Cari transaksi...">

            </div>

            <!-- FILTER TIPE -->
            <div class="col-md-2">

                <label>Tipe</label>

                <select
                    id="filterTipe"
                    class="form-control">

                    <option value="">
                        Semua
                    </option>

                    <option value="Masuk">
                        Masuk
                    </option>

                    <option value="Keluar">
                        Keluar
                    </option>

                    <option value="Transfer">
                        Transfer
                    </option>

                </select>

            </div>

            <!-- TANGGAL -->
            <div class="col-md-2">

                <label>Dari</label>

                <input
                    type="date"
                    id="tanggalAwal"
                    class="form-control">

            </div>

            <div class="col-md-2">

                <label>Sampai</label>

                <input
                    type="date"
                    id="tanggalAkhir"
                    class="form-control">

            </div>

            <!-- EXPORT -->
            <div class="col-md-2 d-flex align-items-end">

                <a
                    href="export_transaksi.php"
                    class="btn btn-success w-100">

                    <i class="bi bi-file-earmark-excel"></i>

                    Export

                </a>

            </div>

        </div>

    </div>

    <!-- ========================= -->
    <!-- TABLE -->
    <!-- ========================= -->

    <div class="card card-transaksi">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>Unit</th>
                        <th>Barang</th>

                    </tr>

                </thead>

                <tbody id="tableTransaksi">

                    <?php

                    $q = $conn->query("

SELECT 
    t.*,
    
    ua.nama_unit as unit_asal_nama,
    ut.nama_unit as unit_tujuan_nama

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

                        // ======================
                        // DETAIL BARANG
                        // ======================
                        $detail = $conn->query("

SELECT 
    td.jumlah,
    b.nama_barang,
    b.merk,
    b.tipe,
    b.satuan

FROM transaksi_detail td

JOIN barang b
ON td.id_barang=b.id_barang

WHERE td.id_transaksi='$d[id_transaksi]'

");

                    ?>

                        <tr
                            class="transaksi-row"

                            data-search="
<?= strtolower(
                            $d['id_transaksi'] . ' ' .
                                $d['tipe'] . ' ' .
                                $d['unit_asal_nama'] . ' ' .
                                $d['unit_tujuan_nama']
                        ) ?>
"

                            data-tipe="<?= $d['tipe'] ?>"

                            data-tanggal="<?= $d['tanggal'] ?>">

                            <td>

                                <b>

                                    <?= $d['id_transaksi'] ?>

                                </b>

                            </td>

                            <td>

                                <?= date(
                                    'd M Y',
                                    strtotime($d['tanggal'])
                                ) ?>

                            </td>

                            <td>

                                <span class="badge <?= $badge ?>">

                                    <?= $d['tipe'] ?>

                                </span>

                            </td>

                            <td>

                                <div class="info-text">

                                    <?php

                                    if ($d['tipe'] == 'Masuk') {

                                        echo "
Masuk ke:
<b>$d[unit_tujuan_nama]</b>
";
                                    } elseif ($d['tipe'] == 'Keluar') {

                                        echo "
Keluar dari:
<b>$d[unit_asal_nama]</b>
";
                                    } else {

                                        echo "
$d[unit_asal_nama]
→
$d[unit_tujuan_nama]
";
                                    }

                                    ?>

                                </div>

                            </td>

                            <td>

                                <div class="detail-box">

                                    <?php

                                    while ($x = $detail->fetch_assoc()) {

                                    ?>

                                        <div class="mb-1">

                                            <b>

                                                <?= $x['nama_barang'] ?>

                                            </b>

                                            <?= !empty($x['merk'])
                                                ? '| ' . $x['merk']
                                                : '' ?>

                                            <?= !empty($x['tipe'])
                                                ? '| ' . $x['tipe']
                                                : '' ?>

                                            <br>

                                            <span class="info-text">

                                                <?= number_format($x['jumlah']) ?>

                                                <?= $x['satuan'] ?>

                                            </span>

                                        </div>

                                    <?php } ?>

                                </div>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    // =================================
    // FILTER
    // =================================
    function filterTable() {

        let search =
            document
            .getElementById("searchTransaksi")
            .value.toLowerCase();

        let tipe =
            document
            .getElementById("filterTipe")
            .value;

        let awal =
            document
            .getElementById("tanggalAwal")
            .value;

        let akhir =
            document
            .getElementById("tanggalAkhir")
            .value;

        document
            .querySelectorAll(".transaksi-row")
            .forEach(row => {

                let text =
                    row.dataset.search;

                let rowTipe =
                    row.dataset.tipe;

                let tanggal =
                    row.dataset.tanggal;

                let show = true;

                // SEARCH
                if (!text.includes(search)) {
                    show = false;
                }

                // TIPE
                if (tipe && rowTipe != tipe) {
                    show = false;
                }

                // TANGGAL
                if (awal && tanggal < awal) {
                    show = false;
                }

                if (akhir && tanggal > akhir) {
                    show = false;
                }

                row.style.display =
                    show ? '' : 'none';

            });

    }

    // ==============================
    // EVENT
    // ==============================
    document
        .getElementById("searchTransaksi")
        .addEventListener("keyup", filterTable);

    document
        .getElementById("filterTipe")
        .addEventListener("change", filterTable);

    document
        .getElementById("tanggalAwal")
        .addEventListener("change", filterTable);

    document
        .getElementById("tanggalAkhir")
        .addEventListener("change", filterTable);
</script>