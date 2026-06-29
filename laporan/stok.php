<?php

include '../layout/header.php';
include '../helpers/kampus.php';

?>

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
    rel="stylesheet">

<style>
    .card-stock {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        transition: 0.2s;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .card-stock:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
    }

    .search-box {
        border-radius: 30px;
    }

    .badge-kampus {
        background: #0d6efd;
        color: white;
        font-size: 14px;
        padding: 8px 14px;
        border-radius: 10px;
    }

    .info-text {
        font-size: 13px;
        color: #666;
    }

    .foto-barang {

        width: 48px;

        height: 48px;

        border-radius: 10px;

        object-fit: cover;

        border: 1px solid #eee;

        background: #fff;

    }

    .foto-kosong {

        width: 48px;

        height: 48px;

        border-radius: 10px;

        background: #f5f5f5;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #999;

        font-size: 18px;

        border: 1px solid #eee;

    }

    .barang-wrap {

        display: flex;

        align-items: center;

        gap: 12px;

    }

    .stok-badge {
        background: #198754;
        color: white;
        border-radius: 10px;
        padding: 5px 10px;
        font-size: 13px;
    }

    .stok-minim {
        background: #dc3545;
    }

    /* =========================
    SCROLL TIPIS
    ========================= */

    .scroll-tipis {

        max-height: 650px;

        overflow-y: auto;

        overflow-x: auto;

    }

    /* CHROME */
    .scroll-tipis::-webkit-scrollbar {

        width: 6px;

        height: 6px;

    }

    .scroll-tipis::-webkit-scrollbar-thumb {

        background: #c7c7c7;

        border-radius: 10px;

    }

    .scroll-tipis::-webkit-scrollbar-track {

        background: #f1f1f1;

    }

    /* FIREFOX */
    .scroll-tipis {

        scrollbar-width: thin;

        scrollbar-color: #c7c7c7 #f1f1f1;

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

    <!-- ========================= -->
    <!-- QUERY FILTER -->
    <!-- ========================= -->

    <?php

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

    // ==========================
    // TOTAL HASIL FILTER
    // ==========================
    $total_data = $conn->query("

SELECT COUNT(*) as total

FROM stok s

JOIN barang b
ON s.id_barang=b.id_barang

JOIN unit u
ON s.id_unit=u.id_unit

WHERE $whereSQL

")->fetch_assoc()['total'];

    ?>

    <!-- ========================= -->
    <!-- HEADER -->
    <!-- ========================= -->

    <div class="d-flex justify-content-between align-items-start mb-4">

        <div>

            <div class="d-flex align-items-center gap-2">

                <h4 class="mb-0">
                    Laporan Stok
                </h4>

                <small class="text-muted">

                    <?= number_format($total_data) ?>

                    item

                </small>

            </div>

            <div class="info-text">
                Monitoring stok inventory per kampus
            </div>

        </div>

        <div class="badge-kampus">

            <i class="bi bi-building"></i>

            <?= $kampus['nama_kampus'] ?>

        </div>

    </div>

    <!-- ========================= -->
    <!-- FILTER -->
    <!-- ========================= -->

    <div class="card card-stock p-3 mb-4">

        <form method="GET" id="formFilter">

            <div class="row">

                <!-- SEARCH -->
                <div class="col-md-3">

                    <label>Cari Barang</label>

                    <input
                        type="text"
                        name="search"
                        class="form-control search-box"
                        placeholder="Cari barang..."
                        value="<?= $_GET['search'] ?? '' ?>">

                </div>

                <!-- UNIT -->
                <div class="col-md-3">

                    <label>Unit</label>

                    <select
                        name="unit"
                        class="form-control">

                        <option value="">
                            Semua Unit
                        </option>

                        <?php

                        $qUnit = $conn->query("

SELECT *

FROM unit

WHERE id_kampus='$id_kampus'

ORDER BY nama_unit

");

                        while ($u = $qUnit->fetch_assoc()) {

                            $selected = '';

                            if (
                                isset($_GET['unit'])
                                &&
                                $_GET['unit'] == $u['id_unit']
                            ) {

                                $selected = 'selected';
                            }

                        ?>

                            <option
                                value="<?= $u['id_unit'] ?>"
                                <?= $selected ?>>

                                <?= $u['nama_unit'] ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- KATEGORI -->
                <div class="col-md-3">

                    <label>Kategori</label>

                    <select
                        name="kategori"
                        class="form-control">

                        <option value="">
                            Semua Kategori
                        </option>

                        <?php

                        $qKategori = $conn->query("

SELECT DISTINCT kategori

FROM barang

ORDER BY kategori

");

                        while ($k = $qKategori->fetch_assoc()) {

                            $selected = '';

                            if (
                                isset($_GET['kategori'])
                                &&
                                $_GET['kategori'] == $k['kategori']
                            ) {

                                $selected = 'selected';
                            }

                        ?>

                            <option
                                value="<?= $k['kategori'] ?>"
                                <?= $selected ?>>

                                <?= $k['kategori'] ?>

                            </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- EXPORT -->
                <div class="col-md-3 d-flex align-items-end">

                    <a

                        href="export_stok.php?

search=<?= $_GET['search'] ?? '' ?>

&unit=<?= $_GET['unit'] ?? '' ?>

&kategori=<?= $_GET['kategori'] ?? '' ?>

"

                        class="btn btn-success w-100">

                        <i class="bi bi-file-earmark-excel"></i>

                        Export Excel

                    </a>

                </div>

            </div>

        </form>

    </div>

    <!-- ========================= -->
    <!-- TABLE -->
    <!-- ========================= -->

    <div class="card card-stock">

        <div class="table-responsive scroll-tipis">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Barang</th>
                        <th>Kategori</th>
                        <th>Unit</th>
                        <th>Stok</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $q = $conn->query("

SELECT 
    s.stok,
    
    b.nama_barang,
    b.merk,
    b.tipe,
    b.satuan,
    b.kategori,
    b.foto,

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

                    $q = $conn->query("

SELECT
s.stok,

b.nama_barang,
b.gambar,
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

ORDER BY b.nama_barang ASC

");

                    if (!$q) {

                        die('SQL ERROR:<br><br>'
                            .
                            $conn->error);
                    }

                    while ($d = $q->fetch_assoc()) {

                        $stokClass = '';

                        if ($d['stok'] <= 5) {

                            $stokClass = 'stok-minim';
                        }

                    ?>

                        <tr>

                            <td>

                                <div class="d-flex align-items-center">

                                    <?php if (!empty($d['gambar'])) { ?>

                                        <img
                                            src="../uploads/<?= $d['gambar'] ?>"
                                            style="
width:50px;
height:50px;
object-fit:cover;
border-radius:10px;
margin-right:12px;
border:1px solid #eee;
">

                                    <?php } else { ?>

                                        <div
                                            style="
width:50px;
height:50px;
background:#f5f5f5;
border-radius:10px;

display:flex;
align-items:center;
justify-content:center;

margin-right:12px;
">

                                            <i class="bi bi-image text-secondary"></i>

                                        </div>

                                    <?php } ?>

                                    <div>

                                        <div>
                                            <b>

                                                <?= $d['nama_barang'] ?>

                                            </b>
                                        </div>

                                        <div class="info-text">

                                            <?= $d['merk'] ?>

                                            <?= !empty($d['tipe'])
                                                ? '| ' . $d['tipe']
                                                : '' ?>

                                        </div>

                                    </div>

                                </div>

                            </td>

                            <td>

                                <?= $d['kategori'] ?>

                            </td>

                            <td>

                                <?= $d['nama_unit'] ?>

                            </td>

                            <td>

                                <span class="stok-badge <?= $stokClass ?>">

                                    <?= number_format($d['stok']) ?>

                                    <?= $d['satuan'] ?>

                                </span>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    // ==========================
    // AUTO FILTER
    // ==========================
    document
        .querySelectorAll(
            '#formFilter input, #formFilter select'
        )
        .forEach(el => {

            el.addEventListener('change', function() {

                document
                    .getElementById('formFilter')
                    .submit();

            });

        });

    // ==========================
    // SEARCH DELAY
    // ==========================
    let timeout = null;

    document
        .querySelector('input[name="search"]')
        .addEventListener('keyup', function() {

            clearTimeout(timeout);

            timeout = setTimeout(() => {

                document
                    .getElementById('formFilter')
                    .submit();

            }, 500);

        });
</script>