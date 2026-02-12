<?php
session_start();
include 'connect.php';

if(isset($_POST['signUp'])){

    $first = $_POST['firstName'];
    $last  = $_POST['lastName'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $program = $_POST['program'];
    $year    = $_POST['year_level'];

    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $exists = $check->get_result();

    if($exists->num_rows > 0){
        echo "<script>alert('Email Address Already Exists!'); window.location='index.php';</script>";
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO users (firstName,lastName,email,password) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $first, $last, $email, $password);
    $stmt->execute();

    $user_id = $stmt->insert_id;

    $date = date("Y-m-d");

    $enroll = $conn->prepare("INSERT INTO enrollments (user_id, program_id, enrollment_date, year_level, status) 
                              VALUES (?, ?, ?, ?, 'active')");
    $enroll->bind_param("iiss", $user_id, $program, $date, $year);
    $enroll->execute();

    echo "<script>alert('Account Created Successfully!'); window.location='index.php';</script>";
}
?>
