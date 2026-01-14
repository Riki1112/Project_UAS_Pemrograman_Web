<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
    exit;
}

include "config/database.php";

$keyword = $_GET['keyword'] ?? '';

if ($keyword) {
    $stmt = $conn->prepare(
        "SELECT * FROM mahasiswa WHERE nim LIKE ? OR nama LIKE ?"
    );
    $search = "%$keyword%";
    $stmt->bind_param("ss", $search, $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM mahasiswa");
}

$jumlah = $result->num_rows;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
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
        
    </style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body class="bg-light">

<?php if ($jumlah == 0 && $keyword): ?>
<script>
Swal.fire({
    icon: 'warning',
    title: 'Data tidak ditemukan',
    text: 'Mahasiswa yang Anda cari tidak ada',
    confirmButtonText: 'OK',
    allowOutsideClick: false
    }).then((result) => {
    if (result.isConfirmed) {
        window.location.href = "index.php";
    }
});
</script>
<?php endif; ?>


<div class="container mt-4">
    <h2 class="mb-3">Data Mahasiswa</h2>

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Cari nama / NIM"
                   value="<?= htmlspecialchars($keyword) ?>">
            <button class="btn btn-primary">Cari</button>
        </div>
    </form>

    <a href="mahasiswa/tambah.php" class="btn btn-primary mb-3">+ Tambah Mahasiswa</a>
    

    <table class="table table-bordered table-striped">
        <tr>
            <th>No</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        <?php if ($jumlah > 0): ?>
    <?php $no = 1; ?>
    <?php while ($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $row['nim'] ?></td>
        <td><?= $row['nama'] ?></td>
        <td><?= $row['jurusan'] ?></td>
        <td>
            <a href="mahasiswa/edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="mahasiswa/hapus.php?id=<?= $row['id'] ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('Hapus data?')">
                    Hapus
                </a>

        </td>
    </tr>
    <?php endwhile; ?>
<?php else: ?>
    <tr>
        <td colspan="5" class="text-center text-muted">
            <strong>Data tidak ditemukan</strong>
        </td>
    </tr>
<?php endif; ?>

    </table>

    <a href="dashboard.php" class="btn btn-primary mb-3">← Kembali ke Dashboard</a>
</div>

</body>
</html>
