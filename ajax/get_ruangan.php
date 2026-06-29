<?php

include '../config.php';

$id_unit = $_GET['id_unit'];

$q = $conn->query("

SELECT *

FROM ruangan

WHERE id_unit='$id_unit'

ORDER BY nama_ruangan

");

$data = [];

while ($d = $q->fetch_assoc()) {

    $data[] = $d;
}

echo json_encode($data);
