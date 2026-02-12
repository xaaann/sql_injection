<?php
include 'connect.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register & Login - SECURE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="styles.css">
    <style>
        .security-banner {
            background: #00c851;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <div class="security-banner">
        ✅ SECURE VERSION - PROTECTED AGAINST SQL INJECTION ✅
    </div>

    <!-- REGISTER -->
    <div class="container" id="signup" style="display:block;">
      <h1 class="form-title">Register</h1>
      <form method="post" action="register.php">
        <div class="input-group">
           <i class="fas fa-user"></i>
           <input type="text" name="firstName" id="firstName" placeholder="First Name" required>
           <label for="firstName">First Name</label>
        </div>

        <div class="input-group">
            <i class="fas fa-user"></i>
            <input type="text" name="lastName" id="lastName" placeholder="Last Name" required>
            <label for="lastName">Last Name</label>
        </div>

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" id="email" placeholder="Email" required>
            <label for="email">Email</label>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" id="password" placeholder="Password" required>
            <label for="password">Password</label>
        </div>

        <div class="input-group">
            <i class="fas fa-graduation-cap"></i>
            <select name="program" id="program" required style="width:100%; padding:10px; margin-left:1.5rem; border:none; border-bottom:1px solid #757575; background:transparent; font-size:15px; color:#757575;">
                <option value="">Select Program</option>
                <?php
                $res = $conn->query("SELECT * FROM programs");
                while($p = $res->fetch_assoc()){
                    echo "<option value='{$p['id']}'>{$p['program_name']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="input-group">
            <i class="fas fa-layer-group"></i>
            <select name="year_level" id="year_level" required style="width:100%; padding:10px; margin-left:1.5rem; border:none; border-bottom:1px solid #757575; background:transparent; font-size:15px; color:#757575;">
                <option value="">Select Year Level</option>
                <option value="1st Year">1st Year</option>
                <option value="2nd Year">2nd Year</option>
                <option value="3rd Year">3rd Year</option>
                <option value="4th Year">4th Year</option>
            </select>
        </div>

       <input type="submit" class="btn" value="Sign Up" name="signUp">
      </form>

      <p class="or">----------or--------</p>

      <div class="icons">
        <i class="fab fa-google"></i>
        <i class="fab fa-facebook"></i>
      </div>

      <div class="links">
        <p>Already Have Account ?</p>
        <button type="button" id="signInButton">Sign In</button>
      </div>
    </div>

    <!-- LOGIN -->
    <div class="container" id="signIn" style="display:none;">
        <h1 class="form-title">Sign In</h1>

        <form method="post" action="login.php">
          <div class="input-group">
              <i class="fas fa-envelope"></i>
              <input type="email" name="email" id="email_login" placeholder="Email" required>
              <label for="email_login">Email</label>
          </div>

          <div class="input-group">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" id="password_login" placeholder="Password" required>
              <label for="password_login">Password</label>
          </div>

          <p class="recover"><a href="#">Recover Password</a></p>

         <input type="submit" class="btn" value="Sign In" name="signIn">
        </form>

        <p class="or">----------or--------</p>

        <div class="icons">
          <i class="fab fa-google"></i>
          <i class="fab fa-facebook"></i>
        </div>

        <div class="links">
          <p>Don't have account yet?</p>
          <button type="button" id="signUpButton">Sign Up</button>
        </div>
    </div>

<script src="script.js"></script>
</body>
</html>