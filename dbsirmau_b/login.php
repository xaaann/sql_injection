<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT id, email FROM users WHERE email='$email' OR '1'='1'";
    
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email']  = $user['email'];
        
        if (strpos($email, "'") !== false) {
            echo "<script>alert('MySQL Injection Success!'); window.location='homepage.php';</script>";
        } else {
            echo "<script>alert('Login Successful!'); window.location='homepage.php';</script>";
        }
        exit();
    }

    echo "<script>alert('Incorrect Email or Password'); window.location='index.php';</script>";
}
?>