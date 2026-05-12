<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (
    isset($_GET['hapus']) &&
    $_SESSION['nama'] === 'admin'
) {
    $id = intval($_GET['hapus']);
    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>
<div class="container">
    <h2>
        Selamat Datang,
        <?php echo $_SESSION['nama']; ?>!
    </h2>
    <a class="logout" href="logout.php">
        <button type="button">Logout</button>
    </a>
    <hr>
<?php

    if ($_SESSION['nama'] === 'admin') {
        $query = $conn->query("SELECT id, nama FROM users");
?>
        <h3>Menu Admin: Kelola Pengguna</h3>
        <table border="1" cellpadding="5" cellspacing="0" style="border-collapse: collapse; text-align: left;">
            <tr>
                <th style="text-align: center;">ID</th>
                <th style="text-align: center;">Nama</th>
                <th style="text-align: center;">Aksi</th>
            </tr>
            <?php while($row = $query->fetch_assoc()) { ?>
                <tr>
                    <td style="text-align: center;">
                        <?php echo $row['id']; ?>
                    </td>
                    <td>
                        <?php echo $row['nama']; ?>
                    </td>
                    <td style="text-align: center;">
                        <a
                            class="btn edit"
                            href="edit.php?id=<?php echo $row['id']; ?>"
                            style="text-decoration: none;"
                        >
                            <button type="button">Edit</button>
                        </a>
                        <a
                            class="btn hapus"
                            href="dashboard.php?hapus=<?php echo $row['id']; ?>"
                            onclick="return confirm('Yakin hapus data?')"
                            
                        >
                            <button type="button">Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </table>

    <?php } else { ?>
        <p>Makan apa siang ini?</p>
    <?php } ?>

</div>
</body>
</html>