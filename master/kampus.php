<?php
ob_start();

include '../layout/header.php';
include '../config.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .card-kampus {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: 0.2s;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-kampus:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .search-box {
        border-radius: 30px;
    }

    .icon-kampus {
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
</style>

<div class="container mt-3">

    <!-- ===================== -->
    <!-- HEADER -->
    <!-- ===================== -->

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            Master Kampus
        </h4>

        <div>

            <?php

            $total = $conn->query("
        SELECT COUNT(*) as jml
        FROM kampus
        ")->fetch_assoc();

            ?>

            <span class="badge bg-primary">
                Total :
                <?= $total['jml'] ?>
            </span>

        </div>

    </div>

    <?php

    // ==========================
    // HAPUS
    // ==========================
    if (isset($_GET['hapus'])) {

        $id = (int)$_GET['hapus'];

        // cek apakah dipakai unit
        $cek = $conn->query("
    SELECT COUNT(*) as total
    FROM unit
    WHERE id_kampus='$id'
    ");

        $dipakai = $cek->fetch_assoc()['total'];

        if ($dipakai > 0) {

            echo "
        <div class='alert alert-danger'>
        Kampus tidak bisa dihapus karena masih digunakan unit
        </div>
        ";
        } else {

            $stmt = $conn->prepare("
            DELETE FROM kampus
            WHERE id_kampus=?
        ");

            $stmt->bind_param("i", $id);

            if (!$stmt->execute()) {
                die("ERROR DELETE : " . $conn->error);
            }

            header("Location: kampus.php");
            exit;
        }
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
        SELECT * FROM kampus
        WHERE id_kampus=?
    ");

        $stmt->bind_param("i", $edit_id);
        $stmt->execute();

        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
    }

    // ==========================
    // SIMPAN
    // ==========================
    if (isset($_POST['nama_kampus'])) {

        $id_edit = isset($_POST['id_edit'])
            ? (int)$_POST['id_edit']
            : 0;

        $nama = trim($_POST['nama_kampus']);

        // ======================
        // UPDATE
        // ======================
        if ($id_edit > 0) {

            $stmt = $conn->prepare("
            UPDATE kampus SET
            nama_kampus=?
            WHERE id_kampus=?
        ");

            $stmt->bind_param(
                "si",
                $nama,
                $id_edit
            );
        } else {

            // ======================
            // INSERT
            // ======================
            $stmt = $conn->prepare("
            INSERT INTO kampus
            (
                nama_kampus
            )
            VALUES (?)
        ");

            $stmt->bind_param(
                "s",
                $nama
            );
        }

        if (!$stmt->execute()) {
            die("ERROR SIMPAN : " . $conn->error);
        }

        header("Location: kampus.php");
        exit;
    }

    ?>

    <!-- ===================== -->
    <!-- FORM -->
    <!-- ===================== -->

    <div class="card p-3 mb-4">

        <form method="POST">

            <input
                type="hidden"
                name="id_edit"
                value="<?= $edit ? $data['id_kampus'] : 0 ?>">

            <div class="row align-items-end">

                <div class="col-md-4">

                    <label>Nama Kampus</label>

                    <input
                        type="text"
                        name="nama_kampus"
                        class="form-control"
                        required
                        value="<?= $edit ? $data['nama_kampus'] : '' ?>">

                </div>

                <div class="col-md-3">

                    <button class="btn btn-primary">

                        <?= $edit
                            ? 'Update Kampus'
                            : 'Tambah Kampus'
                        ?>

                    </button>

                    <?php if ($edit) { ?>

                        <a
                            href="kampus.php"
                            class="btn btn-secondary">
                            Batal
                        </a>

                    <?php } ?>

                </div>

            </div>

        </form>

    </div>

    <!-- ===================== -->
    <!-- SEARCH -->
    <!-- ===================== -->

    <div class="row mb-4">

        <div class="col-md-4">

            <input
                type="text"
                id="searchKampus"
                class="form-control search-box"
                placeholder="🔍 Cari kampus...">

        </div>

    </div>

    <!-- ===================== -->
    <!-- CARD KAMPUS -->
    <!-- ===================== -->

    <div class="row" id="listKampus">

        <?php

        $q = $conn->query("

SELECT 
    k.*,

    (
        SELECT COUNT(*)
        FROM unit u
        WHERE u.id_kampus=k.id_kampus
    ) as total_unit

FROM kampus k

ORDER BY nama_kampus

");

        while ($d = $q->fetch_assoc()) {

        ?>

            <div
                class="col-md-3 mb-4 kampus-item"

                data-search="<?= strtolower($d['nama_kampus']) ?>">

                <div class="card card-kampus h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <div class="icon-kampus me-3">

                                <i class="bi bi-building"></i>

                            </div>

                            <div>

                                <h5 class="mb-1">

                                    <?= $d['nama_kampus'] ?>

                                </h5>

                                <div class="info-text">

                                    <?= number_format($d['total_unit']) ?>

                                    Unit

                                </div>

                            </div>

                        </div>

                        <hr>

                        <div class="d-grid gap-2">

                            <a
                                href="?edit=<?= $d['id_kampus'] ?>"
                                class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <a
                                href="?hapus=<?= $d['id_kampus'] ?>"
                                onclick="return confirm('Yakin hapus kampus?')"
                                class="btn btn-danger btn-sm">
                                Hapus
                            </a>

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
        .getElementById("searchKampus")
        .addEventListener("keyup", function() {

            let keyword =
                this.value.toLowerCase();

            document
                .querySelectorAll(".kampus-item")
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
</script>