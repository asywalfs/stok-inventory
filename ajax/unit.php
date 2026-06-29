<?php
include '../config.php';

$q = $conn->query("
SELECT u.nama_unit, COUNT(t.id_transaksi) as total
FROM transaksi t
JOIN unit u ON t.unit_asal=u.id_unit
GROUP BY u.nama_unit
");

echo "<h6>Per Unit</h6>";
echo "<table class='table table-sm'>";

while ($d = $q->fetch_assoc()) {
    echo "<tr><td>$d[nama_unit]</td><td>$d[total]</td></tr>";
}

echo "</table>";
