<?php

include '../config.php';
include '../helpers/kampus.php';

header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=kartu_stok.xls");

$where = [];

$where[] = "u.id_kampus='$id_kampus'";

if (!empty($_GET['barang'])) {

    $id_barang = (int)$_GET['barang'];

    $where[] = "
k.id_barang='$id_barang'
";
}

if (!empty($_GET['unit'])) {

    $id_unit = (int)$_GET['unit'];

    $where[] = "
k.id_unit='$id_unit'
";
}

if (!empty($_GET['dari'])) {

    $dari = $_GET['dari'];

    $where[] = "
DATE(k.tanggal) >= '$dari'
";
}

if (!empty($_GET['sampai'])) {

    $sampai = $_GET['sampai'];

    $where[] = "
DATE(k.tanggal) <= '$sampai'
";
}

$whereSQL = implode(
    ' AND ',
    $where
);

?>

<table border="1">

    <tr>

        <th>Tanggal</th>
        <th>ID Transaksi</th>
        <th>Barang</th>
        <th>Merk</th>
        <th>Tipe Barang</th>
        <th>Unit</th>
        <th>Tipe</th>
        <th>Masuk</th>
        <th>Keluar</th>
        <th>Saldo</th>
        <th>Satuan</th>

    </tr>

    <?php

    $q = $conn->query("

SELECT 

    k.*,

    b.nama_barang,
    b.merk,
    b.tipe as tipe_barang,
    b.satuan,

    u.nama_unit

FROM kartu_stok k

JOIN barang b
ON k.id_barang=b.id_barang

JOIN unit u
ON k.id_unit=u.id_unit

WHERE $whereSQL

ORDER BY 
k.tanggal DESC,
k.id_kartu DESC

");

    while ($d = $q->fetch_assoc()) {

    ?>

        <tr>

            <td>

                <?= date(
                    'd-m-Y H:i',
                    strtotime($d['tanggal'])
                ) ?>

            </td>

            <td>

                <?= $d['id_transaksi'] ?>

            </td>

            <td>

                <?= $d['nama_barang'] ?>

            </td>

            <td>

                <?= $d['merk'] ?>

            </td>

            <td>

                <?= $d['tipe_barang'] ?>

            </td>

            <td>

                <?= $d['nama_unit'] ?>

            </td>

            <td>

                <?= $d['tipe'] ?>

            </td>

            <td>

                <?= $d['masuk'] ?>

            </td>

            <td>

                <?= $d['keluar'] ?>

            </td>

            <td>

                <?= $d['saldo'] ?>

            </td>

            <td>

                <?= $d['satuan'] ?>

            </td>

        </tr>

    <?php } ?>

</table>