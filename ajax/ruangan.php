<?php
include '../config.php';

$q = $conn->query("
SELECT r.nama_ruangan, SUM(d.jumlah) as total
FROM transaksi t
JOIN transaksi_detail d ON t.id_transaksi=d.id_transaksi
JOIN ruangan r ON t.ruangan=r.id_ruangan
GROUP BY r.nama_ruangan
");

echo "<h6>Per Ruangan</h6>";
echo "<table class='table table-sm'>";

while ($d = $q->fetch_assoc()) {
    echo "<tr><td>$d[nama_ruangan]</td><td>$d[total]</td></tr>";
}

echo "</table>";
