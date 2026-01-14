<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}

include "config/database.php";


$totalMahasiswa = $conn->query(
    "SELECT COUNT(*) AS total FROM mahasiswa"
)->fetch_assoc()['total'];

$totalUser = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
)->fetch_assoc()['total'];


$latest = $conn->query(
    "SELECT nim, nama, jurusan 
     FROM mahasiswa 
     ORDER BY id DESC 
     LIMIT 100"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1cc88a, #002cb0ff);
        }

        .card-form {
            width: 100%;
            max-width: 500px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            background-color: #fff;
        }

        body {
            overflow: hidden; 
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }

    
        .content-scroll {
            margin-top: 56px;
            height: calc(100vh - 56px);
            overflow-y: auto;
            padding-bottom: 40px; /* ⬅️ penting agar scroll terasa */
        }


    </style>
    
</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">🎓 Sistem Data Mahasiswa</span>
<ul class="navbar-nav ms-auto">
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center text-white"
           href="#"
           role="button"
           data-bs-toggle="dropdown"
           aria-expanded="false">
            👤 <?= htmlspecialchars($_SESSION['username']); ?>
        </a>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="profil_admin.php">
                    🧑‍💼 Profil Admin
                </a>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <a class="dropdown-item text-danger" href="auth/logout.php">
                    🚪 Logout
                </a>
            </li>
        </ul>
    </li>
</ul>

    </div>
</nav>

<!-- CONTENT -->
<div class="content-scroll">
    <div class="container mt-4">


    <!-- JUDUL -->
<div class="mb-4">
    <h2 class="fw-bold">Dashboard</h2>
    <p class="text-muted">Ringkasan data mahasiswa</p>
</div>


    <!-- STATISTIK -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6>Total Mahasiswa</h6>
                    <h2><?= $totalMahasiswa; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6>Total User</h6>
                    <h2><?= $totalUser; ?></h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow text-center">
                <div class="card-body">
                    <h6>Status Sistem</h6>
                    <span class="badge bg-success">Online</span>
                </div>
            </div>
        </div>
    </div>

    <!-- AKSI CEPAT -->
    <div class="mb-4">
        <a href="index.php" class="btn btn-primary">
            📚 Kelola Data Mahasiswa
        </a>
    </div>

    <!-- DATA TERBARU -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Mahasiswa Terbaru
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <tr>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                </tr>

                <?php if ($latest->num_rows > 0): ?>
                    <?php while ($row = $latest->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['nim']); ?></td>
                        <td><?= htmlspecialchars($row['nama']); ?></td>
                        <td><?= htmlspecialchars($row['jurusan']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">Belum ada data</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>
    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
