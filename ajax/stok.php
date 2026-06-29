<?php
include '../config.php';

$q = $conn->query("
SELECT b.nama_barang, u.nama_unit, s.stok
FROM stok s
JOIN barang b ON s.id_barang=b.id_barang
JOIN unit u ON s.id_unit=u.id_unit
ORDER BY b.nama_barang
");

echo "<table class='table table-bordered table-sm'>";
echo "<tr><th>Barang</th><th>Unit</th><th>Stok</th></tr>";

while ($d = $q->fetch_assoc()) {

    $class = "";
    if ($d['stok'] <= 0) $class = "style='background:#ffb3b3'";
    elseif ($d['stok'] <= 5) $class = "style='background:#fff3cd'";

    echo "<tr $class>
        <td>{$d['nama_barang']}</td>
        <td>{$d['nama_unit']}</td>
        <td>{$d['stok']}</td>
    </tr>";
}

echo "</table>";
