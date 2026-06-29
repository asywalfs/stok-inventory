<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

ob_start();

include '../layout/header.php';

// ==========================
// MASTER KATEGORI
// ==========================
$kategoriList = [

    'Perangkat Utama',

    'Periferal & Aksesoris',

    'Sparepart & Komponen',

    'Tools & Consumable'

];

?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .card-barang {
        transition: 0.2s;
        border-radius: 15px;
        overflow: hidden;
        border: none;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-barang:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .img-barang {
        height: 180px;
        object-fit: cover;
        background: #f5f5f5;
    }

    .kategori-filter {
        cursor: pointer;
        padding: 8px 15px;
        border-radius: 30px;
        background: #f1f1f1;
        margin-right: 8px;
        transition: 0.2s;
        white-space: nowrap;
        font-size: 14px;
    }

    .kategori-filter:hover,
    .kategori-filter.active {
        background: #0d6efd;
        color: white;
    }

    .search-box {
        border-radius: 30px;
    }

    .badge {
        font-size: 11px;
    }
</style>

<?php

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

<div class="container mt-3">

    <div class="d-flex justify-content-between align-items-center mb-3">

        <div>

            <h4 class="mb-1">
                Master Barang
            </h4>

            <div class="text-muted small">
                Kelola data barang inventory
            </div>

        </div>

    </div>

    <?php

    // ==========================
    // HAPUS
    // ==========================
    if (isset($_GET['hapus'])) {

        $id = (int)$_GET['hapus'];

        $stmt = $conn->prepare("
            DELETE FROM barang 
            WHERE id_barang=?
        ");

        $stmt->bind_param("i", $id);

        if (!$stmt->execute()) {

            die("ERROR DELETE : " . $conn->error);
        }

        header("Location: barang.php?success=hapus");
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
            FROM barang 
            WHERE id_barang=?
        ");

        $stmt->bind_param("i", $edit_id);

        $stmt->execute();

        $result = $stmt->get_result();

        $data = $result->fetch_assoc();
    }

    // ==========================
    // SIMPAN
    // ==========================
    if (isset($_POST['nama_barang'])) {

        $id_edit  = isset($_POST['id_edit'])
            ? (int)$_POST['id_edit']
            : 0;

        $nama     = trim($_POST['nama_barang']);
        $kategori = trim($_POST['kategori']);
        $merk     = trim($_POST['merk']);
        $tipe     = trim($_POST['tipe']);
        $satuan   = trim($_POST['satuan']);
        $barcode  = trim($_POST['barcode']);
        $harga    = (int)$_POST['harga'];

        if (empty($nama)) {

            die("Nama barang wajib diisi");
        }

        // ======================
        // UPLOAD
        // ======================
        $gambar = '';

        if (!empty($_FILES['gambar']['name'])) {

            if (!is_dir("../uploads")) {

                mkdir("../uploads");
            }

            $ext = pathinfo(
                $_FILES['gambar']['name'],
                PATHINFO_EXTENSION
            );

            $gambar =
                time() . '.' . $ext;

            move_uploaded_file(
                $_FILES['gambar']['tmp_name'],
                "../uploads/" . $gambar
            );
        }

        // ======================
        // UPDATE
        // ======================
        if ($id_edit > 0) {

            if ($gambar != '') {

                $stmt = $conn->prepare("
                    UPDATE barang SET

                    nama_barang=?,
                    kategori=?,
                    merk=?,
                    tipe=?,
                    satuan=?,
                    barcode=?,
                    harga=?,
                    gambar=?

                    WHERE id_barang=?
                ");

                $stmt->bind_param(
                    "ssssssisi",
                    $nama,
                    $kategori,
                    $merk,
                    $tipe,
                    $satuan,
                    $barcode,
                    $harga,
                    $gambar,
                    $id_edit
                );
            } else {

                $stmt = $conn->prepare("
                    UPDATE barang SET

                    nama_barang=?,
                    kategori=?,
                    merk=?,
                    tipe=?,
                    satuan=?,
                    barcode=?,
                    harga=?

                    WHERE id_barang=?
                ");

                $stmt->bind_param(
                    "ssssssii",
                    $nama,
                    $kategori,
                    $merk,
                    $tipe,
                    $satuan,
                    $barcode,
                    $harga,
                    $id_edit
                );
            }

            $redirect = 'edit';
        } else {

            // ======================
            // INSERT
            // ======================
            $stmt = $conn->prepare("
                INSERT INTO barang
                (
                    nama_barang,
                    kategori,
                    merk,
                    tipe,
                    satuan,
                    barcode,
                    harga,
                    gambar
                )

                VALUES
                (?,?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "ssssssis",
                $nama,
                $kategori,
                $merk,
                $tipe,
                $satuan,
                $barcode,
                $harga,
                $gambar
            );

            $redirect = 'tambah';
        }

        if (!$stmt->execute()) {

            die("ERROR SIMPAN : " . $conn->error);
        }

        header("Location: barang.php?success=$redirect");
        exit;
    }

    ?>

    <!-- ========================= -->
    <!-- FORM -->
    <!-- ========================= -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <form method="POST" enctype="multipart/form-data">

                <input
                    type="hidden"
                    name="id_edit"
                    value="<?= $edit ? $data['id_barang'] : 0 ?>">

                <div class="row">

                    <!-- NAMA -->
                    <div class="col-md-3 mb-3">

                        <label>Nama Barang</label>

                        <input
                            type="text"
                            name="nama_barang"
                            class="form-control"
                            required
                            value="<?= $edit ? $data['nama_barang'] : '' ?>">

                    </div>

                    <!-- KATEGORI -->
                    <div class="col-md-2 mb-3">

                        <label>Kategori</label>

                        <select
                            name="kategori"
                            class="form-control"
                            required>

                            <option value="">
                                -- Pilih --
                            </option>

                            <?php

                            foreach ($kategoriList as $kat) {

                                $selected = '';

                                if (
                                    $edit &&
                                    $data['kategori'] == $kat
                                ) {

                                    $selected = 'selected';
                                }

                                echo "
                                <option
                                value='$kat'
                                $selected
                                >
                                $kat
                                </option>
                                ";
                            }

                            ?>

                        </select>

                    </div>

                    <!-- MERK -->
                    <div class="col-md-2 mb-3">

                        <label>Merk</label>

                        <input
                            type="text"
                            name="merk"
                            class="form-control"
                            value="<?= $edit ? $data['merk'] : '' ?>">

                    </div>

                    <!-- TIPE -->
                    <div class="col-md-2 mb-3">

                        <label>Tipe</label>

                        <input
                            type="text"
                            name="tipe"
                            class="form-control"
                            value="<?= $edit ? $data['tipe'] : '' ?>">

                    </div>

                    <!-- SATUAN -->
                    <div class="col-md-1 mb-3">

                        <label>Satuan</label>

                        <input
                            type="text"
                            name="satuan"
                            class="form-control"
                            value="<?= $edit ? $data['satuan'] : '' ?>">

                    </div>

                    <!-- HARGA -->
                    <div class="col-md-2 mb-3">

                        <label>Harga</label>

                        <input
                            type="number"
                            name="harga"
                            class="form-control"
                            value="<?= $edit ? $data['harga'] : 0 ?>">

                    </div>

                    <!-- BARCODE -->
                    <div class="col-md-3 mb-3">

                        <label>Barcode</label>

                        <input
                            type="text"
                            name="barcode"
                            class="form-control"
                            value="<?= $edit ? $data['barcode'] : '' ?>">

                    </div>

                    <!-- GAMBAR -->
                    <div class="col-md-3 mb-3">

                        <label>Gambar</label>

                        <input
                            type="file"
                            name="gambar"
                            class="form-control">

                    </div>

                    <!-- BUTTON -->
                    <div class="col-md-3 mb-3 d-flex align-items-end">

                        <button class="btn btn-primary w-100">

                            <?= $edit
                                ? 'Update Barang'
                                : 'Tambah Barang'
                            ?>

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    <!-- ========================= -->
    <!-- SEARCH -->
    <!-- ========================= -->

    <div class="mb-3">

        <input
            type="text"
            id="searchBarang"
            class="form-control search-box"
            placeholder="🔍 Cari barang...">

    </div>

    <!-- ========================= -->
    <!-- FILTER KATEGORI -->
    <!-- ========================= -->

    <div class="d-flex flex-wrap gap-2 mb-4">

        <div
            class="kategori-filter active"
            data-filter="all">

            Semua

        </div>

        <?php

        foreach ($kategoriList as $kat) {

            echo "

            <div
            class='kategori-filter'
            data-filter='$kat'
            >

            $kat

            </div>

            ";
        }

        ?>

    </div>

    <!-- ========================= -->
    <!-- LIST -->
    <!-- ========================= -->

    <div class="row" id="listBarang">

        <?php

        $q = $conn->query("
            SELECT *
            FROM barang
            ORDER BY nama_barang
        ");

        while ($d = $q->fetch_assoc()) {

        ?>

            <div
                class="col-md-3 mb-4 barang-item"

                data-kategori="<?= $d['kategori'] ?>"

                data-search="
                <?= strtolower(
                    $d['nama_barang'] . ' ' .
                        $d['merk'] . ' ' .
                        $d['tipe'] . ' ' .
                        $d['kategori']
                ) ?>
                ">

                <div class="card card-barang h-100">

                    <?php if (!empty($d['gambar'])) { ?>

                        <img
                            src="../uploads/<?= $d['gambar'] ?>"
                            class="img-barang">

                    <?php } else { ?>

                        <div class="img-barang d-flex align-items-center justify-content-center">

                            <i
                                class="bi bi-image text-secondary"
                                style="font-size:50px;">
                            </i>

                        </div>

                    <?php } ?>

                    <div class="card-body">

                        <div class="mb-2">

                            <span class="badge bg-primary">

                                <?= $d['kategori'] ?>

                            </span>

                        </div>

                        <h5>

                            <?= $d['nama_barang'] ?>

                        </h5>

                        <div class="text-muted small mb-2">

                            <?= $d['merk'] ?>

                            <?= !empty($d['tipe'])
                                ? '| ' . $d['tipe']
                                : '' ?>

                        </div>

                        <div class="small mb-2">

                            Barcode:
                            <b><?= $d['barcode'] ?></b>

                        </div>

                        <div class="fw-bold text-success mb-2">

                            Rp <?= number_format($d['harga']) ?>

                        </div>

                        <div class="small mb-3">

                            Satuan:
                            <?= $d['satuan'] ?>

                        </div>

                        <div class="d-grid gap-2">

                            <a
                                href="?edit=<?= $d['id_barang'] ?>"
                                class="btn btn-warning btn-sm">

                                Edit

                            </a>

                            <button
                                type="button"
                                class="btn btn-danger btn-sm"
                                onclick="hapusData('?hapus=<?= $d['id_barang'] ?>')">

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
    // ==========================
    // SEARCH
    // ==========================
    document
        .getElementById("searchBarang")
        .addEventListener("keyup", function() {

            let keyword =
                this.value.toLowerCase();

            document
                .querySelectorAll(".barang-item")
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

    // ==========================
    // FILTER KATEGORI
    // ==========================
    document
        .querySelectorAll(".kategori-filter")
        .forEach(btn => {

            btn.addEventListener("click", function() {

                document
                    .querySelectorAll(".kategori-filter")
                    .forEach(b => {

                        b.classList.remove("active");

                    });

                this.classList.add("active");

                let kategori =
                    this.dataset.filter;

                document
                    .querySelectorAll(".barang-item")
                    .forEach(item => {

                        let kat =
                            item.dataset.kategori;

                        if (
                            kategori == 'all' ||
                            kat == kategori
                        ) {

                            item.style.display = "";

                        } else {

                            item.style.display = "none";

                        }

                    });

            });

        });

    // ==========================
    // HAPUS
    // ==========================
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