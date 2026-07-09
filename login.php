<?php
    session_start();
    require "functions.php";

    if(isset($_POST["submit"])) {
        login($_POST);
    } 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
</head>
<body>
    <h2>Form Login</h2>
    <form action="" method="POST" autocomplete="off">
        <table>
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
                <td colspan="2" style="text-align: right;">
                    <button type="submit" name="submit" id="submit">Login</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>