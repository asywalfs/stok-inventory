<?php
include '../layout/header.php';
include '../config.php';
include '../helpers/function.php';

$id_kampus = $_SESSION['id_kampus'];

$id = generateID($conn);
?>

<?php
if (isset($_GET['success'])) {
?>

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                Swal.fire({

                    icon: 'success',

                    title: 'Berhasil',

                    text: 'Transaksi berhasil disimpan',

                    timer: 2000,

                    showConfirmButton: false

                });

            });
    </script>

<?php } ?>

<!-- SELECT2 -->
<link
    href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
    rel="stylesheet" />

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script
    src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js">
</script>

<style>
    #hasil_pencarian {

        position: absolute;

        top: 100%;

        left: 0;

        width: 100%;

        z-index: 9999;

        background: white;

        max-height: 250px;

        overflow-y: auto;

        border-radius: 10px;

        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);

        margin-top: 5px;

    }

    .suggest-item {

        cursor: pointer;

        padding: 10px;

        border-bottom: 1px solid #f1f1f1;

        transition: .15s;

    }

    .suggest-item:hover {

        background: #eef4ff;

    }

    #hasil_pencarian {

        max-height: 320px;

        overflow-y: auto;

    }

    .card-box {
        border: none;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .scan-box {
        border-radius: 15px;
        border: 2px solid #0d6efd;
        font-size: 20px;
        height: 55px;
    }

    .table th {
        background: #f8f9fa;
        vertical-align: middle;
    }

    .qty {
        min-width: 80px;
    }

    .select-barang {
        min-width: 250px;
    }

    .badge-kampus {
        background: #0d6efd;
        color: white;
        font-size: 14px;
        padding: 8px 14px;
        border-radius: 10px;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        padding-top: 4px;
        border: 1px solid #ced4da !important;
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

    <div class="d-flex justify-content-between align-items-center mb-3">

        <h4 class="mb-0">
            Input Transaksi
        </h4>

        <div class="badge-kampus">

            <i class="bi bi-building"></i>

            <?= $kampus['nama_kampus'] ?>

        </div>

    </div>

    <!-- ========================= -->
    <!-- SCAN -->
    <!-- ========================= -->

    <div class="card card-box p-3 mb-3">

        <div class="row align-items-end">

            <div class="col-md-4">
                <label class="mb-2">
                    Tipe Transaksi
                </label>

                <select
                    name="tipe"
                    id="tipe"
                    class="form-control form-control-lg"
                    onchange="aturForm()">
                    <option value="">
                        -- Pilih --
                    </option>
                    <option value="Masuk">
                        Masuk
                    </option>

                    <option value="Keluar">
                        Keluar
                    </option>

                    <option value="Transfer">
                        Transfer
                    </option>

                </select>


            </div>
            <div class="col-md-8 position-relative">


                <label class="mb-2">
                    Scan Barcode
                </label>

                <input
                    type="text"
                    id="scan_barcode"
                    class="form-control scan-box"
                    autofocus

                    placeholder="🔍 Scan / ketik barang...">

                <!-- review pencarian -->
                <div
                    id="hasil_pencarian"
                    class="list-group mt-1"
                    style="
        position:absolute;
        z-index:9999;
        width:100%;
    ">
                </div>

            </div>

        </div>

    </div>

    <form action="simpan.php" method="POST">

        <input
            type="hidden"
            name="tipe"
            id="hidden_tipe"
            value="Masuk">

        <!-- ========================= -->
        <!-- INFORMASI TRANSAKSI -->
        <!-- ========================= -->

        <div class="card card-box p-3 mb-3">

            <div class="row">

                <div class="col-md-2">

                    <label>ID Transaksi</label>

                    <input
                        name="id_transaksi"
                        class="form-control"
                        value="<?= $id ?>"
                        readonly>

                </div>

                <div class="col-md-2">

                    <label>Tanggal</label>

                    <input
                        type="date"
                        name="tanggal"
                        class="form-control"
                        value="<?= date('Y-m-d') ?>">

                </div>

                <!-- UNIT ASAL -->
                <div class="col-md-3">

                    <label>Unit Asal</label>

                    <select
                        name="unit_asal"
                        id="unit_asal"
                        class="form-control">

                        <?php

                        $q = $conn->query("

SELECT *

FROM unit

WHERE id_kampus='$id_kampus'

ORDER BY nama_unit

");

                        while ($d = $q->fetch_assoc()) {

                            echo "
<option value='$d[id_unit]'>
$d[nama_unit]
</option>
";
                        }

                        ?>

                    </select>

                </div>

                <!-- UNIT TUJUAN -->
                <div class="col-md-3">

                    <label>Unit Tujuan</label>

                    <select
                        name="unit_tujuan"
                        id="unit_tujuan"
                        class="form-control">

                        <?php

                        $q = $conn->query("

SELECT *

FROM unit

WHERE id_kampus='$id_kampus'

ORDER BY nama_unit

");

                        while ($d = $q->fetch_assoc()) {

                            echo "
<option value='$d[id_unit]'>
$d[nama_unit]
</option>
";
                        }

                        ?>

                    </select>

                </div>

                <!-- RUANGAN -->
                <div class="col-md-2">

                    <label>Ruangan</label>

                    <select
                        name="ruangan"
                        id="ruangan"
                        class="form-control">

                        <option value="">
                            -- Pilih --
                        </option>

                    </select>

                </div>

            </div>

        </div>

        <!-- ========================= -->
        <!-- DETAIL BARANG -->
        <!-- ========================= -->

        <div class="card card-box p-3">

            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="mb-0">
                    Detail Barang
                </h5>

                <button
                    type="button"
                    onclick="tambahBaris()"
                    class="btn btn-secondary btn-sm">

                    + Tambah Barang

                </button>

            </div>

            <div class="table-responsive">

                <table class="table table-bordered align-middle" id="tabelBarang">

                    <thead>

                        <tr>

                            <th width="55%">
                                Barang
                            </th>

                            <th width="15%">
                                Stok
                            </th>

                            <th width="15%">
                                Qty
                            </th>

                            <th width="10%">
                                Satuan
                            </th>

                            <th width="5%">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    </tbody>

                </table>

            </div>

            <div class="mt-3">

                <button
                    class="btn btn-primary btn-lg"
                    id="btnSimpan"
                    disabled>

                    💾 Simpan Transaksi

                </button>

            </div>

        </div>

    </form>

</div>

<script>
    // ===================================
    // INIT SELECT2
    // ===================================
    function initSelect2() {

        $('.select2').select2({

            width: '100%',

            placeholder: 'Cari barang...'

        });

    }

    // ===================================
    // UPDATE TOMBOL SIMPAN
    // ===================================
    function updateButtonSimpan() {

        let rows =
            document.querySelectorAll(
                "#tabelBarang tbody tr"
            );

        let btn =
            document.getElementById(
                "btnSimpan"
            );

        btn.disabled =
            rows.length === 0;

    }

    // ===================================
    // AUTO ISI DETAIL BARANG
    // ===================================
    function ubahBarang(select) {

        let row = select.closest("tr");

        let option =
            select.options[select.selectedIndex];

        let satuan =
            option.dataset.satuan || '';

        row.querySelector(".satuan").value =
            satuan;

        cekStok(select);

        row.querySelector(".qty").focus();

    }

    // ===================================
    // LOAD RUANGAN
    // ===================================
    function loadRuangan() {

        let unit =
            document.getElementById("unit_asal").value;

        fetch(
                "../ajax/get_ruangan.php?id_unit=" +
                unit
            )
            .then(res => res.json())
            .then(data => {

                let html =
                    '<option value="">-- Pilih --</option>';

                data.forEach(r => {

                    html += `
<option value="${r.id_ruangan}">
${r.nama_ruangan}
</option>
`;

                });

                document.getElementById("ruangan")
                    .innerHTML = html;

            });

    }

    // ===================================
    // TAMBAH BARIS
    // ===================================
    function tambahBaris(qtyInput = 1) {

        let tbody =
            document.querySelector(
                "#tabelBarang tbody"
            );

        let row =
            document.createElement("tr");

        row.innerHTML = `

<td>

<select
name="barang[]"
class="form-control barang select2"
onchange="ubahBarang(this)"
>

<?php

$q = $conn->query("
SELECT * FROM barang
ORDER BY nama_barang
");

while ($d = $q->fetch_assoc()) {

?>

<option
value="<?= $d['id_barang'] ?>"

data-satuan="<?= $d['satuan'] ?>"
>

<?= $d['nama_barang'] ?>

<?= !empty($d['merk']) ? ' | ' . $d['merk'] : '' ?>

<?= !empty($d['tipe']) ? ' | ' . $d['tipe'] : '' ?>

</option>

<?php } ?>

</select>

</td>

<td>

<input 
type="text" 
class="form-control stok" 
readonly
>

</td>

<td>

<input
type="number"
name="qty[]"
class="form-control qty"
value="${qtyInput}"
>

</td>

<td>

<input
type="text"
class="form-control satuan"
readonly
>

</td>

<td>

<button
type="button"
onclick="hapusBaris(this)"
class="btn btn-danger btn-sm"
>

X

</button>

</td>

`;

        tbody.appendChild(row);

        $(row).find('.select2').select2({

            width: '100%',

            placeholder: 'Cari barang...'

        });

        ubahBarang(
            row.querySelector("select")
        );

        updateButtonSimpan();

    }

    // ===================================
    // HAPUS BARIS
    // ===================================
    function hapusBaris(btn) {

        btn.closest("tr").remove();

        updateButtonSimpan();

    }

    // ===================================
    // CEK STOK
    // ===================================
    function cekStok(select) {

        let barang = select.value;

        let unit =
            document.getElementById("unit_asal").value;

        let row =
            select.closest("tr");

        let stokInput =
            row.querySelector(".stok");

        fetch(
                "../ajax/get_stok.php?barang=" +
                barang +
                "&unit=" + unit
            )
            .then(res => res.json())
            .then(data => {

                stokInput.value =
                    data.stok || 0;

            });

    }

    // ===================================
    // UPDATE STOK SAAT UNIT BERUBAH
    // ===================================
    document
        .getElementById("unit_asal")
        .addEventListener("change", function() {

            document.querySelectorAll(".barang")
                .forEach(el => {

                    cekStok(el);

                });

            loadRuangan();

        });

    // ===================================
    // VALIDASI STOK
    // ===================================
    document.addEventListener("input", function(e) {

        if (e.target.classList.contains("qty")) {

            let row =
                e.target.closest("tr");

            let stok =
                parseInt(
                    row.querySelector(".stok").value
                ) || 0;

            let qty =
                parseInt(e.target.value) || 0;

            if (qty > stok) {

                e.target.style.border =
                    "2px solid red";

            } else {

                e.target.style.border = "";

            }

        }

    });

    // ===================================
    // TIPE TRANSAKSI
    // ===================================
    function aturForm() {

        let tipe =
            document.getElementById("tipe").value;

        document.getElementById("hidden_tipe")
            .value = tipe;

        let asal =
            document.getElementById("unit_asal");

        let tujuan =
            document.getElementById("unit_tujuan");

        // =========================
        // MASUK
        // =========================
        if (tipe === "Masuk") {

            // unit asal tidak bisa dipilih manual
            asal.disabled = true;

            tujuan.disabled = false;

            // otomatis mengikuti tujuan
            asal.value = tujuan.value;

        }

        // =========================
        // KELUAR
        // =========================
        else if (tipe === "Keluar") {

            asal.disabled = false;

            tujuan.disabled = true;

            tujuan.value = asal.value;

        }

        // =========================
        // TRANSFER
        // =========================
        else {

            asal.disabled = false;

            tujuan.disabled = false;

        }

        // reload ruangan
        loadRuangan();

        // refresh stok
        document.querySelectorAll(".barang")
            .forEach(el => {

                cekStok(el);

            });

    }

    // ===================================
    // SYNC UNIT KELUAR
    // ===================================
    document
        .getElementById("unit_asal")
        .addEventListener("change", function() {

            let tipe =
                document.getElementById("tipe").value;

            let tujuan =
                document.getElementById("unit_tujuan");

            // =====================
            // KELUAR
            // =====================
            if (tipe === "Keluar") {

                tujuan.value = this.value;

            }

            loadRuangan();

            document.querySelectorAll(".barang")
                .forEach(el => {

                    cekStok(el);

                });

        });

    // ===================================
    // SYNC UNIT MASUK
    // ===================================
    document
        .getElementById("unit_tujuan")
        .addEventListener("change", function() {

            let tipe =
                document.getElementById("tipe").value;

            let asal =
                document.getElementById("unit_asal");

            // =====================
            // MASUK
            // =====================
            if (tipe === "Masuk") {

                asal.value = this.value;

            }

            loadRuangan();

            document.querySelectorAll(".barang")
                .forEach(el => {

                    cekStok(el);

                });

        });
    // ===================================
    // SCAN BARCODE
    // ===================================
    document
        .getElementById("scan_barcode")
        .addEventListener("keypress", function(e) {

            if (e.key === "Enter") {

                e.preventDefault();

                let barcode =
                    this.value.trim();

                if (!barcode) return;

                fetch(
                        "../ajax/get_barang.php?q=" +
                        encodeURIComponent(barcode)
                    )
                    .then(res => res.json())
                    .then(data => {

                        if (data.error) {

                            alert(
                                "Barcode tidak ditemukan"
                            );

                            this.value = '';

                            this.focus();

                            return;

                        }

                        inputQtyBarang(
                            data.id_barang
                        );

                        this.value = '';

                        this.focus();

                    });

            }

        });
    // ===================================
    // INPUT QTY + VALIDASI STOK
    // ===================================
    function inputQtyBarang(id) {

        let unit =
            document.getElementById(
                "unit_asal"
            ).value;

        // ambil stok dulu
        fetch(
                "../ajax/get_stok.php?barang=" +
                id +
                "&unit=" +
                unit
            )

            .then(
                res => res.json()
            )

            .then(data => {

                let stok =
                    parseInt(
                        data.stok || 0
                    );

                // kalau stok kosong
                if (
                    document.getElementById("tipe").value !==
                    "Masuk" &&
                    stok <= 0
                ) {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Stok Tidak Tersedia',

                        text: 'Barang ini tidak memiliki stok'

                    });

                    return;

                }

                Swal.fire({

                        title: 'Jumlah Barang',

                        input: 'number',

                        inputValue: '',

                        showCancelButton: true,

                        confirmButtonText: 'Tambah',

                        cancelButtonText: 'Batal',

                        html: `

<div
style="
font-size:13px;
color:#777;
margin-top:-5px;
">

Stok tersedia :

<b>

${stok}

</b>

</div>

`,

                        inputAttributes: {

                            min: 1,

                            max: stok

                        },

                        inputValidator: (value) => {

                            value =
                                parseInt(value);

                            if (
                                !value ||
                                value <= 0
                            ) {

                                return "Jumlah wajib diisi";

                            }

                            // validasi hanya keluar/transfer
                            if (

                                document
                                .getElementById("tipe")
                                .value !==
                                "Masuk"

                                &&

                                value > stok

                            ) {

                                return `Stok tidak cukup (tersedia ${stok})`;

                            }

                        }

                    })

                    .then(result => {

                        if (
                            result.isConfirmed
                        ) {

                            tambahBarangScan(

                                id,

                                parseInt(
                                    result.value
                                )

                            );

                        }

                        document
                            .getElementById(
                                "scan_barcode"
                            )
                            .focus();

                    });

            });

    }
    // ===================================
    // TAMBAH HASIL SCAN
    // ===================================
    function tambahBarangScan(id, qtyInput = 1) {

        let found = false;

        // =========================
        // CEK JIKA SUDAH ADA
        // =========================
        document.querySelectorAll(".barang")
            .forEach(select => {

                if (
                    parseInt(select.value) ===
                    parseInt(id)
                ) {

                    let row =
                        select.closest("tr");

                    let qty =
                        row.querySelector(".qty");

                    qty.value =
                        parseInt(qty.value || 0) +
                        qtyInput;

                    found = true;

                }

            });

        // =========================
        // JIKA SUDAH ADA
        // =========================
        if (found) {

            document
                .getElementById(
                    "scan_barcode"
                )
                .focus();

            return;

        }

        // =========================
        // TAMBAH ROW BARU
        // =========================
        let tbody =
            document.querySelector(
                "#tabelBarang tbody"
            );

        let row =
            document.createElement("tr");

        row.innerHTML = `

<td>

<select
name="barang[]"
class="form-control barang select2"
onchange="ubahBarang(this)"
>

<?php

$q = $conn->query("
SELECT * FROM barang
ORDER BY nama_barang
");

while ($d = $q->fetch_assoc()) {

?>

<option
value="<?= $d['id_barang'] ?>"
data-satuan="<?= $d['satuan'] ?>"
>

<?= $d['nama_barang'] ?>

<?= !empty($d['merk'])
        ? ' | ' . $d['merk']
        : '' ?>

<?= !empty($d['tipe'])
        ? ' | ' . $d['tipe']
        : '' ?>

</option>

<?php } ?>

</select>

</td>

<td>

<input
type="text"
class="form-control stok"
readonly>

</td>

<td>

<input
type="number"
name="qty[]"
class="form-control qty"
value="${qtyInput}">

</td>

<td>

<input
type="text"
class="form-control satuan"
readonly>

</td>

<td>

<button
type="button"
onclick="hapusBaris(this)"
class="btn btn-danger btn-sm">

X

</button>

</td>

`;

        tbody.appendChild(row);

        let select =
            row.querySelector("select");

        // =========================
        // INIT SELECT2
        // =========================
        $(select).select2({

            width: '100%',

            placeholder: 'Cari barang...'

        });

        // =========================
        // SET VALUE SELECT2
        // =========================
        $(select)
            .val(String(id))
            .trigger('change');

        // =========================
        // FORCE UPDATE
        // =========================
        select.dispatchEvent(
            new Event('change')
        );

        // =========================
        // UPDATE DETAIL
        // =========================
        ubahBarang(select);

        updateButtonSimpan();

        // =========================
        // FOCUS KEMBALI
        // =========================
        document
            .getElementById(
                "scan_barcode"
            )
            .focus();

    }
    // ===================================
    // AUTOCOMPLETE BARANG
    // ===================================
    document
        .getElementById("scan_barcode")
        .addEventListener("keyup", function() {

            let q =
                this.value.trim();

            if (q.length < 1) {

                document
                    .getElementById(
                        "hasil_pencarian"
                    ).innerHTML = '';

                return;

            }

            fetch(
                    "../ajax/search_barang.php?q=" +
                    encodeURIComponent(q)
                )
                .then(res => res.text())
                .then(html => {

                    document
                        .getElementById(
                            "hasil_pencarian"
                        ).innerHTML = html;

                });

        });

    // ===================================
    // PILIH BARANG
    // ===================================
    function pilihBarang(id, nama) {

        document
            .getElementById(
                "hasil_pencarian"
            ).innerHTML = '';

        document
            .getElementById(
                "scan_barcode"
            ).value = '';

        inputQtyBarang(id);

    }

    // =====================================
    // SIMPAN DRAFT TRANSAKSI
    // =====================================
    function simpanDraft() {

        let items = [];

        document
            .querySelectorAll(
                "#tabelBarang tbody tr"
            )
            .forEach(row => {

                items.push({

                    barang: row.querySelector(".barang")?.value,

                    qty: row.querySelector(".qty")?.value

                });

            });

        localStorage.setItem(

            "inventory_draft",

            JSON.stringify(items)

        );

    }

    // =====================================
    // LOAD DRAFT
    // =====================================
    function loadDraft() {

        let draft =
            localStorage.getItem(
                "inventory_draft"
            );

        if (!draft) return;

        try {

            draft =
                JSON.parse(draft);

            draft.forEach(item => {

                if (!item.barang)
                    return;

                tambahBaris(
                    item.qty || 1
                );

                let row =
                    document.querySelector(
                        "#tabelBarang tbody tr:last-child"
                    );

                let select =
                    row.querySelector(
                        ".barang"
                    );

                select.value =
                    item.barang;

                $(select)
                    .trigger(
                        "change"
                    );

                ubahBarang(
                    select
                );

            });

        } catch (e) {

            console.log(e);

        }

    }

    // =====================================
    // CLEAR DRAFT
    // =====================================
    function hapusDraft() {

        localStorage.removeItem(
            "inventory_draft"
        );

    }

    // =====================================
    // AUTO SAVE
    // =====================================
    document.addEventListener(

        "change",

        function(e) {

            if (

                e.target.classList.contains("barang")

                ||

                e.target.classList.contains("qty")

            ) {

                simpanDraft();

            }

        }

    );

    // =====================================
    // HAPUS BARIS → SAVE
    // =====================================
    const hapusBarisLama =
        hapusBaris;

    hapusBaris = function(btn) {

        hapusBarisLama(btn);

        simpanDraft();

    };

    // =====================================
    // TAMBAH BARANG → SAVE
    // =====================================
    const tambahBarangScanLama =
        tambahBarangScan;

    tambahBarangScan =
        function(id, qty) {

            tambahBarangScanLama(
                id,
                qty
            );

            setTimeout(

                () => {

                    simpanDraft();

                },

                100);

        };

    // =====================================
    // SUBMIT → CLEAR
    // =====================================
    document
        .querySelector("form")
        .addEventListener(

            "submit",

            function() {

                hapusDraft();

            }

        );

    // =====================================
    // AUTO RESTORE
    // =====================================
    window.addEventListener(

        "load",

        function() {

            setTimeout(

                () => {

                    loadDraft();

                },

                300);

        });
</script>