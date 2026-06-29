<?php

include '../config.php';
include '../helpers/kampus.php';

// ==========================
// HEADER EXCEL
// ==========================
header("Content-Type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=laporan_stok.xls");

// ==========================
// FILTER
// ==========================
$where = [];

$where[] = "
u.id_kampus='$id_kampus'
";

// SEARCH
if (!empty($_GET['search'])) {

    $search = $conn->real_escape_string(
        $_GET['search']
    );

    $where[] = "

(
    b.nama_barang LIKE '%$search%'
    OR
    b.merk LIKE '%$search%'
    OR
    b.tipe LIKE '%$search%'
)

";
}

// UNIT
if (!empty($_GET['unit'])) {

    $id_unit = (int)$_GET['unit'];

    $where[] = "
u.id_unit='$id_unit'
";
}

// KATEGORI
if (!empty($_GET['kategori'])) {

    $kategori = $conn->real_escape_string(
        $_GET['kategori']
    );

    $where[] = "
b.kategori='$kategori'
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
        <th>Barang</th>
        <th>Kategori</th>
        <th>Merk</th>
        <th>Tipe</th>
        <th>Unit</th>
        <th>Stok</th>
        <th>Satuan</th>

    </tr>

    <?php

    $no = 1;

    $q = $conn->query("

SELECT 
    s.stok,
    
    b.nama_barang,
    b.merk,
    b.tipe,
    b.satuan,
    b.kategori,

    u.nama_unit

FROM stok s

JOIN barang b
ON s.id_barang=b.id_barang

JOIN unit u
ON s.id_unit=u.id_unit

WHERE $whereSQL

ORDER BY 
b.nama_barang ASC

");

    while ($d = $q->fetch_assoc()) {

    ?>

        <tr>

            <td>

                <?= $no++ ?>

            </td>

            <td>

                <?= $d['nama_barang'] ?>

            </td>

            <td>

                <?= $d['kategori'] ?>

            </td>

            <td>

                <?= $d['merk'] ?>

            </td>

            <td>

                <?= $d['tipe'] ?>

            </td>

            <td>

                <?= $d['nama_unit'] ?>

            </td>

            <td>

                <?= number_format($d['stok']) ?>

            </td>

            <td>

                <?= $d['satuan'] ?>

            </td>

        </tr>

    <?php } ?>

</table>