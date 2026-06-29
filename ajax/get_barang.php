<?php

include '../config.php';

$q =
    isset($_GET['q'])
    ? trim($_GET['q'])
    : '';

if ($q == '') {

    echo json_encode([
        'error' => true
    ]);

    exit;
}

// ======================================
// 1. BARCODE EXACT
// ======================================
$stmt = $conn->prepare("

SELECT *

FROM barang

WHERE barcode = ?

LIMIT 1

");

$stmt->bind_param(
    "s",
    $q
);

$stmt->execute();

$result =
    $stmt->get_result();

$data =
    $result->fetch_assoc();

// ======================================
// 2. NAMA / MERK / TIPE EXACT
// ======================================
if (!$data) {

    $stmt = $conn->prepare("

SELECT *

FROM barang

WHERE

LOWER(nama_barang) = LOWER(?)

OR LOWER(CONCAT(
    nama_barang,
    ' ',
    merk,
    ' ',
    tipe
)) = LOWER(?)

LIMIT 1

");

    $stmt->bind_param(
        "ss",
        $q,
        $q
    );

    $stmt->execute();

    $result =
        $stmt->get_result();

    $data =
        $result->fetch_assoc();
}

// ======================================
// 3. LIKE PRIORITAS NAMA
// ======================================
if (!$data) {

    $stmt = $conn->prepare("

SELECT *

FROM barang

WHERE

LOWER(CONCAT(
    nama_barang,
    ' ',
    merk,
    ' ',
    tipe
)) LIKE LOWER(?)

ORDER BY nama_barang

LIMIT 1

");

    $like = "%$q%";

    $stmt->bind_param(
        "s",
        $like
    );

    $stmt->execute();

    $result =
        $stmt->get_result();

    $data =
        $result->fetch_assoc();
}

// ======================================
// TIDAK DITEMUKAN
// ======================================
if (!$data) {

    echo json_encode([
        'error' => true
    ]);

    exit;
}

// ======================================
// HASIL
// ======================================
echo json_encode([

    'id_barang' =>
    $data['id_barang']

]);
