<?php
session_start();
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();

        // Handle both MD5 (old) and bcrypt (new) passwords
        if (strlen($user['password']) == 32) {
            // Old MD5 password
            if (md5($password) === $user['password']) {
                
                // Upgrade to bcrypt
                $new_hash = password_hash($password, PASSWORD_DEFAULT);
                $update = $conn->prepare("UPDATE users SET password=? WHERE id=?");
                $update->bind_param("si", $new_hash, $user['id']);
                $update->execute();
                
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email']  = $user['email'];
                
                echo "<script>alert('Login Successful!'); window.location='homepage.php';</script>";
                exit();
            }
        } else {
            // New bcrypt password
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['email']  = $user['email'];
                
                echo "<script>alert('Login Successful!'); window.location='homepage.php';</script>";
                exit();
            }
        }
    }

    echo "<script>alert('Incorrect Email or Password'); window.location='index.php';</script>";
}
?>