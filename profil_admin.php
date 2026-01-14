<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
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
    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center min-vh-100">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center">

                    <i class="bi bi-person-circle fs-1 mb-3"></i>
                    <h4 class="mb-1"><?= $_SESSION['username']; ?></h4>
                    <p class="text-muted">Administrator Sistem</p>

                    <hr>

                    <div class="text-start">
                        <p><strong>Username:</strong> <?= $_SESSION['username']; ?></p>
                        <p><strong>Status:</strong> Aktif</p>
                        <p><strong>Role:</strong> Admin</p>
                    </div>

                    <a href="dashboard.php" class="btn btn-primary mt-3">
                        ← Kembali ke Dashboard
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
