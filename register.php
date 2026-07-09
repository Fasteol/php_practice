<?php  
    require "functions.php";

    if(isset($_POST["submit"])) {
        $result = register($_POST);

        if($result > 0) {
            echo "<script>
            alert('User berhasil ditambahkan!');
            window.location.href = 'login.php';
            </script>";
        } 
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Registrasi</title>
</head>
<body>
    <h2>Form Registrasi</h2>
    <form action="" method="POST" autocomplete="off">
        <table>
            <tr>
                <td><label for="fullname">Nama lengkap:</label></td>
                <td>
                    <input type="text" name="fullname" id="fullname" required>
                </td>
            </tr>
            <tr>
                <td><label for="username">Username:</label></td>
                <td>
                    <input type="text" name="username" id="username" required>
                </td>
            </tr>
            <tr>
                <td><label for="password">Password:</label></td>
                <td>
                    <input type="password" name="password" id="password" required>
                </td>
            </tr>
            <tr>
                <td><label for="confirm_password">Konfirmasi Password:</label></td>
                <td>
                    <input type="password" name="confirm_password" id="confirm_password" required>
                </td>
            </tr>
            <tr>
                <td colspan="2" style="text-align: right;">
                    <button type="submit" name="submit" id="submit">Register</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>