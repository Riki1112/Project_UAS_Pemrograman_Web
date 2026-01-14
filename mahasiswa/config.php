<?php
$conn = new mysqli("localhost", "root", "", "uas_web");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
