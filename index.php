<?php
    session_start();
    require "functions.php";

    if(isset($_SESSION["login"])) {
        $tasks = getTasks();
    } else {
        header("Location: login.php");
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Utama</title>
</head>
<body>
    <h1>Daftar Tugas</h1>
    
    <h3>Hallo Selamat Datang, <?= htmlspecialchars($_SESSION["username"]); ?></h3>
    
    <button><a href="tambah.php" style="text-decoration: none; color: inherit;">Tambah</a></button>
    <button><a href="logout.php" style="text-decoration: none; color: inherit;">Logout</a></button>
    <br><br>
    
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Tugas</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        
        <?php $i = 1; ?>
        <?php foreach($tasks as $task) : ?>
        <tr>
            <td><?= $i; ?></td>
            <td><?= $task["task"]; ?></td>
            <td><?= $task["description"]; ?></td>
            <td><?= $task["status"]; ?></td>
            <td>
                <a href="edit.php?id=<?= $task["id"]; ?>">Edit</a> | 
                <a href="hapus.php?id=<?= $task["id"]; ?>" onclick="return confirm('Apakah anda yakin ingin menghapus tugas ini?')">Hapus</a>
            </td>
        </tr>
        <?php $i++; ?>
        <?php endforeach; ?>
    </table>
</body>
</html>