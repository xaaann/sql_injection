<?php
session_start();
include 'connect.php';

if(isset($_POST['signUp'])){
    $firstName = $_POST['firstName'];
    $lastName = $_POST['lastName'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $program_id = $_POST['program'];
    $year_level = $_POST['year_level'];

    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);
    if($result->num_rows > 0){
        echo "<script>alert('Email Address Already Exists!'); window.location='register.php';</script>";
        exit();
    } else {

        $insertUser = "INSERT INTO users(firstName,lastName,email,password)
                       VALUES ('$firstName','$lastName','$email','$password')";
        if($conn->query($insertUser) === TRUE){
            $user_id = $conn->insert_id;


            $enrollment_date = date('Y-m-d');
            $insertEnrollment = "INSERT INTO enrollments(user_id,program_id,enrollment_date,year_level,status)
                                 VALUES ('$user_id','$program_id','$enrollment_date','$year_level','active')";
            if($conn->query($insertEnrollment) === TRUE){
                echo "<script>alert('Account Created Successfully!'); window.location='login.php';</script>";
                exit();
            } else {
                echo "<script>alert('Enrollment Error: ".$conn->error."'); window.location='register.php';</script>";
            }
        } else {
            echo "<script>alert('Error: ".$conn->error."'); window.location='register.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h1 class="form-title">Register</h1>
        <form method="post" action="">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="firstName" placeholder="First Name" required>
                <label>First Name</label>
            </div>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="lastName" placeholder="Last Name" required>
                <label>Last Name</label>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
                <label>Email</label>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
                <label>Password</label>
            </div>
            <div class="input-group">
                <i class="fas fa-graduation-cap"></i>
                <select name="program" required>
                    <option value="">Select Program</option>
                    <?php
                    $programQuery = "SELECT * FROM programs";
                    $programResult = $conn->query($programQuery);
                    if($programResult->num_rows > 0){
                        while($program = $programResult->fetch_assoc()){
                            echo "<option value='".$program['id']."'>".$program['program_name']."</option>";
                        }
                    }
                    ?>
                </select>
            </div>
            <div class="input-group">
                <i class="fas fa-layer-group"></i>
                <select name="year_level" required>
                    <option value="">Select Year Level</option>
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>
            <input type="submit" class="btn" value="Sign Up" name="signUp">
        </form>
        <p class="links">Already have an account? <a href="login.php">Sign In</a></p>
    </div>
</body>
</html>
