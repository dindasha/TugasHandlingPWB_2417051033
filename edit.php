<?php
session_start();
require 'koneksi.php';

if (
    !isset($_SESSION['nama']) ||
    $_SESSION['nama'] !== 'admin'
) {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}
$id = intval($_GET['id']);
$stmt = $conn->prepare(
    "SELECT * FROM users WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {

    header("Location: dashboard.php");
    exit();
}

if (isset($_POST['update'])) {
    $nama = trim($_POST['nama']);
    $password = $_POST['password'];
    $hashed_password = password_hash(
        $password,
        PASSWORD_BCRYPT
    );
    $update = $conn->prepare(
        "UPDATE users
        SET nama = ?, password = ?
        WHERE id = ?"
    );
    $update->bind_param(
        "ssi",
        $nama,
        $hashed_password,
        $id
    );
    if ($update->execute()) {

        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <style>
    </style>
</head>
<body>
<div class="container">
    <h2>Edit Data Pengguna</h2>
    <form method="POST">
        <label>Nama Pengguna</label>
        <input
            type="text"
            name="nama"
            value="<?php echo $user['nama']; ?>"
            required
        >
        <br>
        <br>
        <label>Password Baru</label>
        <input
            type="password"
            name="password"
            required
        >
        <br>
        <br>
        <button type="submit" name="update">
            Simpan Perubahan
        </button>
    </form>
    <br>
    <a href="dashboard.php">
        <button type="button">
            Kembali
        </button>
    </a>
</div>
</body>
</html>