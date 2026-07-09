<?php
    session_start();
    require "functions.php";

    if(!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

    $id = $_GET["id"];

    $result = mysqli_query($conn, "SELECT * FROM tasks WHERE id = '$id'");

    $task = mysqli_fetch_assoc($result); 

    if(isset($_POST["submit"])) {
        $result = editTasks($_POST);

        if($result > 0) {
            echo "<script>
            alert('Tugas berhasil diubah!');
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
    <title>Halaman Edit</title>
</head>
<body>
    <h2>Form Edit</h2>
    <form action="" method="POST" autocomplete="off">
        <input type="hidden" name="id" value="<?= $task["id"]; ?>">
        <table>
            <tr>
                <td><label for="task">Nama Tugas:</label></td>
                <td>
                    <input type="text" name="task" id="task" required value="<?= $task["task"]; ?>">
                </td>
            </tr>
            <tr>
                <td><label for="description">Deskripsi:</label></td>
                <td>
                    <textarea name="description" id="description" required><?= $task["description"]; ?></textarea>
                </td>
            </tr>
              <tr>
                <td><label for="status">Status:</label></td>
                <td>
                    <select name="status" id="status" required>
                        <option value="Belum Selesai" <?= ($task["status"] == "Belum Selesai") ? "selected" : ""; ?>>Belum Selesai</option>
                        <option value="On Progress" <?= ($task["status"] == "On Progress") ? "selected" : ""; ?>>On Progress</option>
                        <option value="Selesai" <?= ($task["status"] == "Selesai") ? "selected" : ""; ?>>Selesai</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right;">
                    <button type="submit" name="submit" id="submit">Edit</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>