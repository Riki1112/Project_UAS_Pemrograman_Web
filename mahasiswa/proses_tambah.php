<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "../config/database.php";

// pastikan form dikirim
if (!isset($_POST['nim'], $_POST['nama'], $_POST['jurusan'])) {
    header("Location: tambah.php");
    exit;
}

$nim     = trim($_POST['nim']);
$nama    = trim($_POST['nama']);
$jurusan = trim($_POST['jurusan']);
$user_id = $_SESSION['user_id'];

// validasi kosong
if ($nim === '' || $nama === '' || $jurusan === '') {
    echo "<script>alert('Semua field wajib diisi');history.back();</script>";
    exit;
}

// validasi NIM angka
if (!ctype_digit($nim)) {
    echo "<script>alert('NIM harus angka');history.back();</script>";
    exit;
}

// insert data
$stmt = $conn->prepare(
    "INSERT INTO mahasiswa (nim, nama, jurusan, user_id)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("sssi", $nim, $nama, $jurusan, $user_id);
$stmt->execute();

// redirect ke halaman list mahasiswa
header("Location: ../index.php");
exit;
