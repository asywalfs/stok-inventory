<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "192.168.143.120";
$user = "sismouser";
$pass = "Ihsanlah1924!";
$db   = "inventory_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$base_url = "http://" . $_SERVER['HTTP_HOST'] . "/SismoInk/inventory/";
