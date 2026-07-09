<?php
    $conn = mysqli_connect("localhost", "root", "", "latihandb");

    function register($data) {
        global $conn;

        $fullname = mysqli_real_escape_string($conn, $data["fullname"]);
        $username = mysqli_real_escape_string($conn, $data["username"]);
        
        $password = $data["password"];
        $confirm_password = $data["confirm_password"];

        $query = "SELECT username FROM users WHERE username = '$username'";
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) === 1) {
            echo "<script>alert('Username sudah terdaftar!!!')</script>";
            return false;
        }

        if($password !== $confirm_password) { 
            echo "<script>alert('Konfirmasi password tidak sesuai!!!')</script>";
            return false;
        }

        $password_hashed = password_hash($password, PASSWORD_DEFAULT);

        $add_user_query = "INSERT INTO users (fullname, username, password) VALUES ('$fullname', '$username', '$password_hashed')"; 
        mysqli_query($conn, $add_user_query);

        if(mysqli_affected_rows($conn) <= 0) {
            echo "<script>alert('Registrasi gagal!!!')</script>";
            return false;
        }

        return mysqli_affected_rows($conn);
    }

    function login($data) {
        global $conn;

        $username = mysqli_real_escape_string($conn, $data["username"]);
        $password = $data["password"];

        $query = "SELECT * FROM users WHERE username = '$username'";
        
        $result = mysqli_query($conn, $query);

        if(mysqli_num_rows($result) === 1) {
            $row = mysqli_fetch_assoc($result);
            $password_hashed = $row["password"];

            if(password_verify($password, $password_hashed)) {
                $_SESSION["login"] = true;
                $_SESSION["username"] = $row["username"];
                header("Location: index.php");
                exit;
            } else {
                return "Password yang anda masukkan salah!!!";
            }
        } else {
            return "Username yang anda masukkan tidak ditemukan!!!"; 
        }
    }

    function getTasks() {
        global $conn;

        $query = "SELECT * FROM tasks";
        $result = mysqli_query($conn, $query);

        $tasks = [];
        foreach($result as $row) {
            $tasks[] = $row;
        }
        return $tasks;
    }

    function addTasks($data) {
        global $conn;

        $task = mysqli_real_escape_string($conn, $data["task"]);
        $description = mysqli_real_escape_string($conn, $data["description"]);
        $status = mysqli_real_escape_string($conn, $data["status"]);

        $query = "INSERT INTO tasks (task, description, status) VALUES ('$task', '$description', '$status')";
        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }

    function editTasks($data) {
        global $conn;

        $id = mysqli_real_escape_string($conn, $data["id"]);
        $task = mysqli_real_escape_string($conn, $data["task"]);
        $description = mysqli_real_escape_string($conn, $data["description"]);
        $status = mysqli_real_escape_string($conn, $data["status"]);

        $query = "UPDATE tasks SET task = '$task', description = '$description', status = '$status' WHERE id = '$id'";
        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }

    function deleteTasks($id) {
        global $conn;

        $query = "DELETE FROM tasks WHERE id = '$id'";
        mysqli_query($conn, $query);

        return mysqli_affected_rows($conn);
    }
?>