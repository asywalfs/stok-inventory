<?php

include '../config.php';
include '../helpers/kampus.php';

// ==========================
// VALIDASI INPUT
// ==========================
if (
    !isset($_GET['barang']) ||
    !isset($_GET['unit'])
) {

    echo json_encode([
        'stok' => 0
    ]);

    exit;
}

$id_barang = (int)$_GET['barang'];
$id_unit   = (int)$_GET['unit'];

// ==========================
// VALIDASI UNIT KAMPUS
// ==========================
$cekUnit = $conn->query("

SELECT *

FROM unit

WHERE 
id_unit='$id_unit'
AND
id_kampus='$id_kampus'

");

if ($cekUnit->num_rows == 0) {

    echo json_encode([
        'stok' => 0
    ]);

    exit;
}

// ==========================
// AMBIL STOK
// ==========================
$q = $conn->query("

SELECT 
    s.stok

FROM stok s

JOIN unit u
ON s.id_unit=u.id_unit

WHERE 
s.id_barang='$id_barang'
AND
s.id_unit='$id_unit'
AND
u.id_kampus='$id_kampus'

LIMIT 1

");

$data = $q->fetch_assoc();

// ==========================
// RESPONSE
// ==========================
echo json_encode([

    'stok' => $data['stok'] ?? 0

]);
