<?php
session_start();
require_once './db/conn.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $first_name      = $_POST['first_name'];
    $last_name       = $_POST['last_name'];
    $username        = $_POST['username'];
    $email           = $_POST['email'];
    $password        = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $address         = $_POST['address'];
    $city            = $_POST['city'];
    $province        = $_POST['province'];
    $postalcode      = $_POST['postalcode'];

    $first_name  = mysqli_real_escape_string($conn, $first_name);
    $last_name   = mysqli_real_escape_string($conn, $last_name);
    $username    = mysqli_real_escape_string($conn, $username);
    $email       = mysqli_real_escape_string($conn, $email);
    $address     = mysqli_real_escape_string($conn, $address);
    $city        = mysqli_real_escape_string($conn, $city);
    $province    = mysqli_real_escape_string($conn, $province);
    $postalcode  = mysqli_real_escape_string($conn, $postalcode);

    if ($password !== $confirm_password) {
        header('Location: signupform.php?error=mismatch');
        exit;
    }

    $options = ['cost' => 12];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT, $options);

    $sql = "INSERT INTO users
                (first_name, last_name, username, email, password, address, city, province, postalcode)
            VALUES 
                ('$first_name', '$last_name', '$username', '$email', '$hashedPassword',
                 '$address', '$city', '$province', '$postalcode')";

    if (mysqli_query($conn, $sql)) {
        $new_id = mysqli_insert_id($conn);
        session_regenerate_id(true);
        $_SESSION['user_id']   = $new_id;
        $_SESSION['user_name'] = $username;
        $_SESSION['email']     = $email;

        header('Location: welcome.php');
        exit;
    } else {
        $errno = mysqli_errno($conn);
        if ($errno == 1062) {
            header('Location: signupform.php?error=exists');
        } else {
            header('Location: signupform.php?error=db');
        }
        exit;
    }

} else {
    header('Location: signupform.php');
    exit;
}
?>
