<?php
include '../config.php';

$q = $conn->query("SELECT tipe, COUNT(*) as total FROM transaksi GROUP BY tipe");

echo "<h6>Tipe</h6>";
echo "<table class='table table-sm'>";

while ($d = $q->fetch_assoc()) {
    echo "<tr><td>$d[tipe]</td><td>$d[total]</td></tr>";
}

echo "</table>";
