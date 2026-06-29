<?php

ob_start();

include '../config.php';
include '../helpers/kampus.php';

// ==========================
// HELPER SALDO
// ==========================
function getSaldo(
    $conn,
    $id_barang,
    $id_unit
) {

    $q = $conn->query("

SELECT saldo

FROM kartu_stok

WHERE
id_barang='$id_barang'
AND
id_unit='$id_unit'

ORDER BY id_kartu DESC

LIMIT 1

");

    $data = $q->fetch_assoc();

    return $data['saldo'] ?? 0;
}

// ==========================
// INSERT KARTU STOK
// ==========================
function insertKartuStok(

    $conn,
    $tanggal,
    $id_barang,
    $id_unit,
    $id_transaksi,
    $tipe,
    $masuk,
    $keluar

) {

    $saldo_lama = getSaldo(
        $conn,
        $id_barang,
        $id_unit
    );

    $saldo_baru =
        $saldo_lama
        +
        $masuk
        -
        $keluar;

    $stmt = $conn->prepare("

INSERT INTO kartu_stok
(
    tanggal,
    id_barang,
    id_unit,
    id_transaksi,
    tipe,
    masuk,
    keluar,
    saldo
)

VALUES (?,?,?,?,?,?,?,?)

");

    $stmt->bind_param(

        "siisiiii",

        $tanggal,
        $id_barang,
        $id_unit,
        $id_transaksi,
        $tipe,
        $masuk,
        $keluar,
        $saldo_baru

    );

    $stmt->execute();
}

// ==========================
// VALIDASI INPUT
// ==========================
if (
    !isset($_POST['id_transaksi']) ||
    !isset($_POST['tanggal']) ||
    !isset($_POST['tipe'])
) {

    die("Data transaksi tidak lengkap");
}

// ==========================
// AMBIL DATA
// ==========================
$id_transaksi = trim($_POST['id_transaksi']);

$tanggal = $_POST['tanggal'];

$tipe = trim($_POST['tipe']);

$unit_asal =
    !empty($_POST['unit_asal'])
    ? (int)$_POST['unit_asal']
    : 0;

$unit_tujuan =
    !empty($_POST['unit_tujuan'])
    ? (int)$_POST['unit_tujuan']
    : 0;

$ruangan =
    !empty($_POST['ruangan'])
    ? (int)$_POST['ruangan']
    : NULL;

// ==========================
// VALIDASI BARANG
// ==========================
if (
    !isset($_POST['barang']) ||
    count($_POST['barang']) == 0
) {

    die("Barang belum dipilih");
}

// ==========================
// VALIDASI UNIT KAMPUS
// ==========================
function validasiUnit(
    $conn,
    $id_unit,
    $id_kampus
) {

    if (!$id_unit) return true;

    $q = $conn->query("

SELECT *

FROM unit

WHERE 
id_unit='$id_unit'
AND
id_kampus='$id_kampus'

");

    return $q->num_rows > 0;
}

// ==========================
// CEK UNIT
// ==========================
if (!validasiUnit(
    $conn,
    $unit_asal,
    $id_kampus
)) {

    die("Unit asal tidak valid");
}

if (!validasiUnit(
    $conn,
    $unit_tujuan,
    $id_kampus
)) {

    die("Unit tujuan tidak valid");
}

// ==========================
// START TRANSACTION
// ==========================
$conn->begin_transaction();

try {

    // ==========================
    // INSERT TRANSAKSI
    // ==========================
    $stmt = $conn->prepare("

INSERT INTO transaksi
(
    id_transaksi,
    tanggal,
    unit_asal,
    unit_tujuan,
    ruangan,
    tipe
)

VALUES (?,?,?,?,?,?)

");

    $stmt->bind_param(
        "ssiiss",
        $id_transaksi,
        $tanggal,
        $unit_asal,
        $unit_tujuan,
        $ruangan,
        $tipe
    );

    $stmt->execute();

    // ==========================
    // LOOP BARANG
    // ==========================
    foreach ($_POST['barang'] as $i => $barang) {

        $id_barang = (int)$barang;

        $qty = (int)$_POST['qty'][$i];

        // ======================
        // VALIDASI QTY
        // ======================
        if ($qty <= 0) {

            throw new Exception(
                "Qty tidak valid"
            );
        }

        // ======================
        // INSERT DETAIL
        // ======================
        $stmt = $conn->prepare("

INSERT INTO transaksi_detail
(
    id_transaksi,
    id_barang,
    jumlah
)

VALUES (?,?,?)

");

        $stmt->bind_param(
            "sii",
            $id_transaksi,
            $id_barang,
            $qty
        );

        $stmt->execute();

        // ======================
        // TRANSAKSI MASUK
        // ======================
        if ($tipe == 'Masuk') {

            $conn->query("

INSERT INTO stok
(
    id_barang,
    id_unit,
    stok
)

VALUES
(
    '$id_barang',
    '$unit_tujuan',
    '$qty'
)

ON DUPLICATE KEY UPDATE

stok = stok + $qty

");

            // ======================
            // KARTU STOK MASUK
            // ======================
            insertKartuStok(

                $conn,
                $tanggal,
                $id_barang,
                $unit_tujuan,
                $id_transaksi,
                'Masuk',
                $qty,
                0

            );
        }

        // ======================
        // TRANSAKSI KELUAR
        // ======================
        elseif ($tipe == 'Keluar') {

            // ==================
            // CEK STOK
            // ==================
            $cek = $conn->query("

SELECT 
    s.stok

FROM stok s

JOIN unit u
ON s.id_unit=u.id_unit

WHERE
s.id_barang='$id_barang'
AND
s.id_unit='$unit_asal'
AND
u.id_kampus='$id_kampus'

LIMIT 1

");

            $data = $cek->fetch_assoc();

            $stok = $data['stok'] ?? 0;

            // ==================
            // VALIDASI STOK
            // ==================
            if ($stok < $qty) {

                throw new Exception(
                    "Stok tidak cukup"
                );
            }

            // ==================
            // KURANGI STOK
            // ==================
            $conn->query("

UPDATE stok

SET stok = stok - $qty

WHERE
id_barang='$id_barang'
AND
id_unit='$unit_asal'

");

            // ======================
            // KARTU STOK KELUAR
            // ======================
            insertKartuStok(

                $conn,
                $tanggal,
                $id_barang,
                $unit_asal,
                $id_transaksi,
                'Keluar',
                0,
                $qty

            );
        }

        // ======================
        // TRANSFER
        // ======================
        elseif ($tipe == 'Transfer') {

            // ==================
            // CEK STOK
            // ==================
            $cek = $conn->query("

SELECT 
    s.stok

FROM stok s

JOIN unit u
ON s.id_unit=u.id_unit

WHERE
s.id_barang='$id_barang'
AND
s.id_unit='$unit_asal'
AND
u.id_kampus='$id_kampus'

LIMIT 1

");

            $data = $cek->fetch_assoc();

            $stok = $data['stok'] ?? 0;

            // ==================
            // VALIDASI STOK
            // ==================
            if ($stok < $qty) {

                throw new Exception(
                    "Stok transfer tidak cukup"
                );
            }

            // ==================
            // KURANGI ASAL
            // ==================
            $conn->query("

UPDATE stok

SET stok = stok - $qty

WHERE
id_barang='$id_barang'
AND
id_unit='$unit_asal'

");

            // ======================
            // KARTU STOK KELUAR
            // ======================
            insertKartuStok(

                $conn,
                $tanggal,
                $id_barang,
                $unit_asal,
                $id_transaksi,
                'Transfer Keluar',
                0,
                $qty

            );

            // ==================
            // TAMBAH TUJUAN
            // ==================
            $conn->query("

INSERT INTO stok
(
    id_barang,
    id_unit,
    stok
)

VALUES
(
    '$id_barang',
    '$unit_tujuan',
    '$qty'
)

ON DUPLICATE KEY UPDATE

stok = stok + $qty

");

            // ======================
            // KARTU STOK MASUK
            // ======================
            insertKartuStok(

                $conn,
                $tanggal,
                $id_barang,
                $unit_tujuan,
                $id_transaksi,
                'Transfer Masuk',
                $qty,
                0

            );
        }
    }

    // ==========================
    // COMMIT
    // ==========================
    $conn->commit();

    // ==========================
    // REDIRECT
    // ==========================
    header("Location: ../laporan/transaksi.php?success=1");
    exit;
}

// ==========================
// ERROR
// ==========================
catch (Exception $e) {

    $conn->rollback();

    echo "

<div style='
padding:20px;
font-family:Arial;
'>

<h3>
Transaksi Gagal
</h3>

<p>

" . $e->getMessage() . "

</p>

<a href='tambah.php'>
Kembali
</a>

</div>

";
}
