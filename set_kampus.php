<?php

session_start();

if (isset($_POST['id_kampus'])) {

    $_SESSION['id_kampus'] =
        $_POST['id_kampus'];
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
