<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_kampus'])) {

    die("Kampus belum dipilih");
}

$id_kampus = $_SESSION['id_kampus'];
