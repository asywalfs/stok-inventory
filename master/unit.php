<?php
ob_start();

include '../layout/header.php';
include '../config.php';

$id_kampus = $_SESSION['id_kampus'];

// ==========================
// NOTIFIKASI
// ==========================
if (isset($_GET['success'])) {

    $text = '';

    if ($_GET['success'] == 'hapus') {
        $text = 'Data berhasil dihapus';
    }

    if ($_GET['success'] == 'tambah') {
        $text = 'Data berhasil ditambahkan';
    }

    if ($_GET['success'] == 'edit') {
        $text = 'Data berhasil diupdate';
    }

?>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            Swal.fire({

                icon: 'success',

                title: 'Berhasil',

                text: '<?= $text ?>',

                timer: 2000,

                showConfirmButton: false

            });

        });
    </script>

<?php } ?>

<?php

// ==========================
// HAPUS
// ==========================
if (isset($_GET['hapus'])) {

    $id = (int)$_GET['hapus'];

    $stmt = $conn->prepare("
        DELETE FROM unit
        WHERE id_unit=?
    ");

    $stmt->bind_param("i", $id);

    if (!$stmt->execute()) {
        die("ERROR DELETE : " . $conn->error);
    }

    header("Location: unit.php?success=hapus");
    exit;
}

// ==========================
// MODE EDIT
// ==========================
$edit = false;
$data = [];

if (isset($_GET['edit'])) {

    $edit = true;

    $id_edit = (int)$_GET['edit'];

    $stmt = $conn->prepare("
        SELECT *
        FROM unit
        WHERE id_unit=?
    ");

    $stmt->bind_param("i", $id_edit);
    $stmt->execute();

    $result = $stmt->get_result();

    $data = $result->fetch_assoc();
}

// ==========================
// SIMPAN
// ==========================
if (isset($_POST['nama_unit'])) {

    $id_edit = isset($_POST['id_edit'])
        ? (int)$_POST['id_edit']
        : 0;

    $nama = trim($_POST['nama_unit']);

    // ======================
    // UPDATE
    // ======================
    if ($id_edit > 0) {

        $stmt = $conn->prepare("
            UPDATE unit SET
            nama_unit=?
            WHERE id_unit=?
        ");

        $stmt->bind_param(
            "si",
            $nama,
            $id_edit
        );

        $redirect = 'edit';
    } else {

        // ======================
        // INSERT
        // ======================
        $stmt = $conn->prepare("
            INSERT INTO unit
            (
                nama_unit,
                id_kampus
            )
            VALUES (?,?)
        ");

        $stmt->bind_param(
            "si",
            $nama,
            $id_kampus
        );

        $redirect = 'tambah';
    }

    if (!$stmt->execute()) {
        die("ERROR SIMPAN : " . $conn->error);
    }

    header("Location: unit.php?success=$redirect");
    exit;
}

?>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
    rel="stylesheet">

<style>
    .card-unit {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: 0.2s;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-unit:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .search-box {
        border-radius: 30px;
    }

    .icon-unit {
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
                Master Unit
            </h4>

            <div class="info-text">
                Kelola unit per kampus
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
                value="<?= $edit ? $data['id_unit'] : 0 ?>">

            <div class="row align-items-end">

                <!-- NAMA UNIT -->
                <div class="col-md-6">

                    <label>Nama Unit</label>

                    <input
                        type="text"
                        name="nama_unit"
                        class="form-control"
                        required
                        value="<?= $edit ? $data['nama_unit'] : '' ?>">

                </div>

                <!-- BUTTON -->
                <div class="col-md-6">

                    <button class="btn btn-primary">

                        <?= $edit
                            ? 'Update Unit'
                            : 'Tambah Unit'
                        ?>

                    </button>

                    <?php if ($edit) { ?>

                        <a
                            href="unit.php"
                            class="btn btn-secondary">
                            Batal
                        </a>

                    <?php } ?>

                </div>

            </div>

        </form>

    </div>

    <!-- SEARCH -->
    <div class="row mb-4">

        <div class="col-md-4">

            <input
                type="text"
                id="searchUnit"
                class="form-control search-box"
                placeholder="🔍 Cari unit...">

        </div>

    </div>

    <!-- CARD UNIT -->
    <div class="row" id="listUnit">

        <?php

        $q = $conn->query("

            SELECT *

            FROM unit

            WHERE id_kampus='$id_kampus'

            ORDER BY nama_unit

        ");

        while ($d = $q->fetch_assoc()) {

        ?>

            <div
                class="col-md-3 mb-4 unit-item"

                data-search="
                <?= strtolower($d['nama_unit']) ?>
                ">

                <div class="card card-unit h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <div class="icon-unit me-3">

                                <i class="bi bi-diagram-3"></i>

                            </div>

                            <div>

                                <h5 class="mb-1">

                                    <?= $d['nama_unit'] ?>

                                </h5>

                                <div class="info-text">

                                    Unit Kampus

                                </div>

                            </div>

                        </div>

                        <hr>

                        <div class="d-grid gap-2">

                            <a
                                href="?edit=<?= $d['id_unit'] ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <button
                                type="button"
                                onclick="hapusData('?hapus=<?= $d['id_unit'] ?>')"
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
        .getElementById("searchUnit")
        .addEventListener("keyup", function() {

            let keyword =
                this.value.toLowerCase();

            document
                .querySelectorAll(".unit-item")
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