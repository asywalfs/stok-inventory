<?php
ob_start();

include '../layout/header.php';
include '../config.php';

$id_kampus = $_SESSION['id_kampus'];

// ==========================
// HAPUS
// ==========================
if (isset($_GET['hapus'])) {

    $id = (int)$_GET['hapus'];

    $stmt = $conn->prepare("
        DELETE FROM ruangan
        WHERE id_ruangan=?
    ");

    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        die("ERROR DELETE : " . $conn->error);
    }

    header("Location: ruangan.php");
    exit;
}

// ==========================
// MODE EDIT
// ==========================
$edit = false;
$data = [];
$edit_id = 0;

if (isset($_GET['edit'])) {

    $edit = true;

    $edit_id = (int)$_GET['edit'];

    $stmt = $conn->prepare("
        SELECT *
        FROM ruangan
        WHERE id_ruangan=?
    ");

    $stmt->bind_param("i", $edit_id);
    $stmt->execute();

    $result = $stmt->get_result();

    $data = $result->fetch_assoc();
}

// ==========================
// SIMPAN
// ==========================
if (isset($_POST['nama_ruangan'])) {

    $id_edit = isset($_POST['id_edit'])
        ? (int)$_POST['id_edit']
        : 0;

    $nama_ruangan =
        trim($_POST['nama_ruangan']);

    $id_unit = $_POST['id_unit'];

    // ======================
    // SIMPAN UNIT TERAKHIR
    // ======================
    $_SESSION['last_id_unit'] = $id_unit;

    // ======================
    // UPDATE
    // ======================
    if ($id_edit > 0) {

        $stmt = $conn->prepare("
            UPDATE ruangan SET
            id_unit=?,
            nama_ruangan=?
            WHERE id_ruangan=?
        ");

        $stmt->bind_param(
            "isi",
            $id_unit,
            $nama_ruangan,
            $id_edit
        );

        if (!$stmt->execute()) {
            die("ERROR UPDATE : " . $conn->error);
        }
    } else {

        // ======================
        // INSERT MULTI RUANGAN
        // ======================
        $ruangan_list =
            explode(
                PHP_EOL,
                $nama_ruangan
            );

        $stmt = $conn->prepare("
            INSERT INTO ruangan
            (
                id_unit,
                nama_ruangan
            )
            VALUES (?,?)
        ");

        foreach ($ruangan_list as $r) {

            $r = trim($r);

            if ($r != '') {

                $stmt->bind_param(
                    "is",
                    $id_unit,
                    $r
                );

                $stmt->execute();
            }
        }
    }

    header("Location: ruangan.php");
    exit;
}

?>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
    rel="stylesheet">

<style>
    .card-ruangan {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: 0.2s;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-ruangan:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .search-box {
        border-radius: 30px;
    }

    .icon-ruangan {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #0d6efd;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .info-text {
        font-size: 13px;
        color: #666;
    }

    .badge-kampus {
        background: #0d6efd;
        color: white;
        font-size: 14px;
        padding: 8px 14px;
        border-radius: 10px;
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

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <h4 class="mb-0">
                Master Ruangan
            </h4>

            <div class="info-text">
                Kelola ruangan per unit
            </div>

        </div>

        <div class="badge-kampus">

            <i class="bi bi-building"></i>

            <?= $kampus['nama_kampus'] ?>

        </div>

    </div>

    <!-- FORM -->
    <div class="card p-3 mb-4">

        <form method="POST">

            <input
                type="hidden"
                name="id_edit"
                value="<?= $edit ? $data['id_ruangan'] : 0 ?>">

            <div class="row">

                <!-- KIRI -->
                <div class="col-md-4">

                    <!-- UNIT -->
                    <div class="mb-3">

                        <label class="fw-bold">
                            Unit
                        </label>

                        <select
                            name="id_unit"
                            class="form-control"
                            required>

                            <?php

                            $q = $conn->query("

                            SELECT *

                            FROM unit

                            WHERE id_kampus='$id_kampus'

                            ORDER BY nama_unit

                        ");

                            while ($u = $q->fetch_assoc()) {

                            ?>

                                <option
                                    value="<?= $u['id_unit'] ?>"

                                    <?= (

                                        (
                                            $edit &&
                                            $data['id_unit'] == $u['id_unit']
                                        )

                                        ||

                                        (
                                            !$edit &&
                                            isset($_SESSION['last_id_unit']) &&
                                            $_SESSION['last_id_unit'] == $u['id_unit']
                                        )

                                    )

                                        ? 'selected'
                                        : ''

                                    ?>>

                                    <?= $u['nama_unit'] ?>

                                </option>

                            <?php } ?>

                        </select>

                    </div>

                    <!-- BUTTON -->
                    <button class="btn btn-primary w-100">

                        <?= $edit
                            ? 'Update Ruangan'
                            : 'Tambah Ruangan'
                        ?>

                    </button>

                    <?php if ($edit) { ?>

                        <a
                            href="ruangan.php"
                            class="btn btn-secondary w-100 mt-2">

                            Batal

                        </a>

                    <?php } ?>

                </div>

                <!-- KANAN -->
                <div class="col-md-8">

                    <label class="fw-bold">

                        Nama Ruangan

                    </label>

                    <?php if ($edit) { ?>

                        <input
                            type="text"
                            name="nama_ruangan"
                            class="form-control"
                            required
                            autofocus
                            value="<?= $data['nama_ruangan'] ?>">

                    <?php } else { ?>

                        <textarea
                            name="nama_ruangan"
                            class="form-control"
                            rows="8"
                            required
                            autofocus
                            placeholder="1 baris = 1 ruangan"></textarea>

                        <div class="small text-muted mt-2">

                            Contoh:
                            Lab Komputer,
                            Ruang Guru,
                            Gudang,
                            Kelas 1,
                            Kelas 2

                        </div>

                    <?php } ?>

                </div>

            </div>

        </form>

    </div>

    <!-- SEARCH -->
    <div class="row mb-4">

        <!-- SEARCH -->
        <div class="row mb-4 align-items-center">

            <!-- SEARCH -->
            <div class="col-md-4">

                <input
                    type="text"
                    id="searchRuangan"
                    class="form-control search-box"
                    placeholder="🔍 Cari ruangan...">

            </div>

            <!-- TOTAL -->
            <div class="col-md-3">

                <?php

                $total_ruangan = $conn->query("

            SELECT COUNT(*) as total

            FROM ruangan r

            LEFT JOIN unit u
            ON r.id_unit=u.id_unit

            WHERE u.id_kampus='$id_kampus'

        ")->fetch_assoc();

                ?>

                <div class="small text-muted">

                    Total Ruangan :
                    <b>

                        <?= number_format($total_ruangan['total']) ?>

                    </b>

                </div>

            </div>

        </div>

    </div>

    <!-- CARD RUANGAN -->
    <div class="row" id="listRuangan">

        <?php

        $q = $conn->query("

            SELECT 
                r.*,
                u.nama_unit

            FROM ruangan r

            LEFT JOIN unit u
            ON r.id_unit=u.id_unit

            WHERE u.id_kampus='$id_kampus'

            ORDER BY u.nama_unit,
            r.nama_ruangan

        ");

        while ($d = $q->fetch_assoc()) {

        ?>

            <div
                class="col-md-3 mb-4 ruangan-item"

                data-search="
                <?= strtolower(
                    $d['nama_ruangan'] . ' ' . $d['nama_unit']
                ) ?>
                ">

                <div class="card card-ruangan h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <div class="icon-ruangan me-3">

                                <i class="bi bi-door-open"></i>

                            </div>

                            <div>

                                <h5 class="mb-1">

                                    <?= $d['nama_ruangan'] ?>

                                </h5>

                                <div class="info-text">

                                    <?= $d['nama_unit'] ?>

                                </div>

                            </div>

                        </div>

                        <hr>

                        <div class="d-grid gap-2">

                            <a
                                href="?edit=<?= $d['id_ruangan'] ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button
                                type="button"
                                onclick="hapusData('?hapus=<?= $d['id_ruangan'] ?>')"
                                class="btn btn-danger btn-sm">
                                Hapus
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

<script>
    // ============================
    // SEARCH
    // ============================
    document
        .getElementById("searchRuangan")
        .addEventListener("keyup", function() {

            let keyword =
                this.value.toLowerCase();

            document
                .querySelectorAll(".ruangan-item")
                .forEach(item => {

                    let text =
                        item.dataset.search;

                    if (text.includes(keyword)) {
                        item.style.display = "";
                    } else {
                        item.style.display = "none";
                    }

                });

        });

    // ============================
    // HAPUS
    // ============================
    function hapusData(url) {

        Swal.fire({

            title: 'Hapus Data?',

            text: 'Data yang dihapus tidak bisa dikembalikan',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Ya, Hapus',

            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed) {

                window.location = url;

            }

        });

    }
</script>