<?php

include '../config.php';

$q = trim($_GET['q'] ?? '');

if ($q == '') {
    exit;
}

$q = $conn->real_escape_string($q);

$data = $conn->query("

SELECT *

FROM barang

WHERE

nama_barang LIKE '%$q%'

OR merk LIKE '%$q%'

OR tipe LIKE '%$q%'

OR barcode LIKE '%$q%'

ORDER BY nama_barang

LIMIT 10

");

while ($d = $data->fetch_assoc()) {

?>

    <div
        class="suggest-item"

        onclick="pilihBarang(
'<?= $d['id_barang'] ?>',
'<?= htmlspecialchars($d['nama_barang']) ?>'
)"

        style="
display:flex;
align-items:center;
gap:12px;
">

        <!-- FOTO -->

        <?php if (!empty($d['gambar'])) { ?>

            <img
                src="../uploads/<?= $d['gambar'] ?>"

                style="
width:55px;
height:55px;

object-fit:cover;

border-radius:10px;

border:1px solid #eee;
">

        <?php } else { ?>

            <div
                style="
width:55px;
height:55px;

background:#f5f5f5;

border-radius:10px;

display:flex;

align-items:center;

justify-content:center;

color:#999;
">

                <i class="bi bi-image"></i>

            </div>

        <?php } ?>

        <!-- DETAIL -->

        <div style="flex:1;">

            <div
                style="
font-weight:600;
font-size:15px;
">

                <?= $d['nama_barang'] ?>

            </div>

            <div
                style="
font-size:12px;
color:#777;
">

                <?= $d['merk'] ?>

                <?= !empty($d['tipe'])
                    ? ' | ' . $d['tipe']
                    : '' ?>

            </div>

            <div
                style="
font-size:11px;
color:#999;
">

                Barcode:
                <?= $d['barcode'] ?>

            </div>

        </div>

    </div>

<?php

}
?>