<?php
    session_start();
    require "functions.php";

    if(!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    if(isset($_POST["submit"])) {
        $result = addTasks($_POST);

        if($result > 0) {
            echo "<script>
            alert('Tugas berhasil ditambahkan!');
            window.location.href = 'index.php';
            </script>";
        }
    }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Tambah</title>
</head>
<body>
    <h2>Form Tambah</h2>
    <form action="" method="POST" autocomplete="off">
        <table>
            <tr>
                <td><label for="task">Nama Tugas:</label></td>
                <td>
                    <input type="text" name="task" id="task" required>
                </td>
            </tr>
            <tr>
                <td><label for="description">Deskripsi:</label></td>
                <td>
                    <textarea name="description" id="description" required></textarea>
                </td>
            </tr>
              <tr>
                <td><label for="status">Status:</label></td>
                <td>
                    <select name="status" id="status">
                        <option value="Belum Selesai">Belum Selesai</option>
                        <option value="On Progress">On Progress</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right;">
                    <button type="submit" name="submit" id="submit">Tambah</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>