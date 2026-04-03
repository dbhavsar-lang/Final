<?php
session_start();
require_once './db/conn.php';

if (isset($_SESSION['user_name'])) {
    header('Location: labsolutions.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email    = $_POST['email'];
    $password = $_POST['password'];
    $email = mysqli_real_escape_string($conn, $email);
    $sql    = "SELECT * FROM client_info WHERE email = '$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row        = mysqli_fetch_assoc($result);
        $dbpassword = $row['password'];

        if (password_verify($password, $dbpassword)) {
            session_regenerate_id(true); 
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['user_name'] = $row['username'];
            $_SESSION['email']     = $row['email'];

            header('Location: welcome.php');
            exit;
        } else {
            header('Location: loginform.php?error=invalid');
            exit;
        }
    } else {
        header('Location: loginform.php?error=notfound');
        exit;
    }

} else {
    header('Location: loginform.php');
    exit;
}
?>
