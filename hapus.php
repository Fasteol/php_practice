<?php
    require "functions.php";

    $id = $_GET["id"];

    $result = deleteTasks($id);

    if($result > 0) {
        echo "<script>
        alert('Tugas berhasil dihapus!');
        window.location.href = 'index.php';
        </script>";
    } else {
        echo "<script>
        alert('Tugas gagal dihapus!');
        window.location.href = 'index.php';
        </script>";
    }
?>