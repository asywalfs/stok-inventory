<?php
function generateID($conn)
{
    $date = date("Ymd");

    $q = $conn->query("SELECT MAX(id_transaksi) as max_id FROM transaksi");
    $d = $q->fetch_assoc();

    $last = $d['max_id'] ?? '';
    $num = 1;

    if ($last && substr($last, 3, 8) == $date) {
        $num = (int) substr($last, -3) + 1;
    }

    return "TRX" . $date . str_pad($num, 3, "0", STR_PAD_LEFT);
}
