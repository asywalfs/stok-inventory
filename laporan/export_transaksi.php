<?php

include '../config.php';
include '../helpers/kampus.php';

// ==========================
// HEADER EXCEL
// ==========================
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan_transaksi.xls");

// ==========================
// FILTER
// ==========================
$where = [];

$where[] = "

(
ua.id_kampus='$id_kampus'
OR
ut.id_kampus='$id_kampus'
)

";

// FILTER TIPE
if (!empty($_GET['tipe'])) {

    $tipe = $conn->real_escape_string(
        $_GET['tipe']
    );

    $where[] = "
    t.tipe='$tipe'
    ";
}

// FILTER TANGGAL
if (!empty($_GET['dari'])) {

    $dari = $_GET['dari'];

    $where[] = "
    DATE(t.tanggal) >= '$dari'
    ";
}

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

<table border="1">

    <tr style="background:#eee;">

        <th>No</th>
        <th>ID Transaksi</th>
        <th>Tanggal</th>
        <th>Tipe</th>
        <th>Unit Asal</th>
        <th>Unit Tujuan</th>
        <th>Ruangan</th>
        <th>Barang</th>
        <th>Qty</th>

    </tr>

    <?php

    $no = 1;

    $q = $conn->query("

SELECT 

    t.*,

    ua.nama_unit as unit_asal_nama,
    ut.nama_unit as unit_tujuan_nama,

    r.nama_ruangan,

    td.jumlah,

    b.nama_barang,
    b.merk,
    b.tipe as tipe_barang,
    b.satuan

FROM transaksi t

LEFT JOIN unit ua
ON t.unit_asal=ua.id_unit

LEFT JOIN unit ut
ON t.unit_tujuan=ut.id_unit

LEFT JOIN ruangan r
ON t.ruangan=r.id_ruangan

LEFT JOIN transaksi_detail td
ON t.id_transaksi=td.id_transaksi

LEFT JOIN barang b
ON td.id_barang=b.id_barang

WHERE $whereSQL

ORDER BY 
t.tanggal DESC,
t.id_transaksi DESC

");

    while ($d = $q->fetch_assoc()) {

    ?>

        <tr>

            <td>

                <?= $no++ ?>

            </td>

            <td>

                <?= $d['id_transaksi'] ?>

            </td>

            <td>

                <?= date(
                    'd-m-Y',
                    strtotime($d['tanggal'])
                ) ?>

            </td>

            <td>

                <?= $d['tipe'] ?>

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

            <td>

                <?= $d['nama_barang'] ?>

                <?= !empty($d['merk'])
                    ? ' | ' . $d['merk']
                    : '' ?>

                <?= !empty($d['tipe_barang'])
                    ? ' | ' . $d['tipe_barang']
                    : '' ?>

            </td>

            <td>

                <?= number_format($d['jumlah']) ?>

                <?= $d['satuan'] ?>

            </td>

        </tr>

    <?php } ?>

</table>