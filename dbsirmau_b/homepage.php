<?php
session_start();
include("connect.php");

if(!isset($_SESSION['email']) || !isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - VULNERABLE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            min-height: 100vh;
            padding: 20px;
            padding-top: 80px;
        }
        
        .warning-banner {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #ff0000;
            color: white;
            padding: 15px;
            text-align: center;
            font-weight: bold;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .header h1 {
            color: #ff6b6b;
            font-size: 2rem;
            margin-bottom: 10px;
        }
        
        .header .info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 15px;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .version-badge {
            background: #ff0000;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: bold;
        }
        
        .btn {
            padding: 10px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-admin {
            background: #ffa502;
            color: white;
        }
        
        .btn-admin:hover {
            background: #ff8800;
        }
        
        .btn-logout {
            background: #333;
            color: white;
        }
        
        .btn-logout:hover {
            background: #000;
        }
        
        .alert-box {
            background: #fff3cd;
            border-left: 4px solid #ff0000;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .alert-box strong {
            color: #ff0000;
        }
        
        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
        }
        
        .profile-card h2 {
            color: #ff6b6b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .info-item {
            padding: 15px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            border-radius: 10px;
            color: white;
        }
        
        .info-item i {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: #ffd700;
        }
        
        .info-label {
            font-size: 0.85rem;
            opacity: 0.9;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ VULNERABLE VERSION - SQL INJECTION POSSIBLE - FOR EDUCATIONAL PURPOSES ONLY ⚠️
    </div>
    
    <div class="container">
        <div class="header">
            <h1>
                <i class="fas fa-user-circle"></i> My Student Dashboard
            </h1>
            <?php 
            // ⚠️ VULNERABILITY: Direct string concatenation (but shows correct user when logged in normally)
            $email = $_SESSION['email'];
            $query = "SELECT firstName, lastName FROM users WHERE email='$email'";
            $result = mysqli_query($conn, $query);
            
            if($row = mysqli_fetch_assoc($result)){
                echo "<p>Welcome back, <strong>" . htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) . "</strong>!</p>";
            }
            ?>
            <div class="info">
                <span class="version-badge">⚠️ VULNERABLE</span>
                <div style="display: flex; gap: 10px;">
                    <a href="admin.php" class="btn btn-admin">
                        <i class="fas fa-users-cog"></i> Admin Panel
                    </a>
                    <a href="logout.php" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            </div>
        </div>
        
        <div class="alert-box">
            <strong><i class="fas fa-exclamation-triangle"></i> SECURITY FLAW:</strong> 
            This page uses vulnerable SQL queries with string concatenation. While it shows only YOUR data when you login normally, 
            an attacker using SQL injection can bypass authentication and potentially access other users' data or admin panels.
        </div>
        
        <div class="profile-card">
            <h2>
                <i class="fas fa-id-card"></i> 
                My Profile Information
            </h2>
            
            <?php 
            // ⚠️ VULNERABILITY: Direct string concatenation in WHERE clause
            $user_id = $_SESSION['user_id'];
            
            $query = "SELECT users.firstName, users.lastName, users.email, users.created_at, 
                       programs.program_name, programs.program_code, 
                       enrollments.year_level, enrollments.enrollment_date, 
                       enrollments.status
                FROM users
                LEFT JOIN enrollments ON users.id = enrollments.user_id
                LEFT JOIN programs ON enrollments.program_id = programs.id
                WHERE users.id = '$user_id'";
            
            $result = mysqli_query($conn, $query);
            
            if($row = mysqli_fetch_assoc($result)){
            ?>
                <div class="info-grid">
                    <div class="info-item">
                        <i class="fas fa-user"></i>
                        <div class="info-label">Full Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($row['firstName'] . ' ' . $row['lastName']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($row['email']); ?></div>
                    </div>
                    
                    <?php if($row['program_name']): ?>
                    <div class="info-item">
                        <i class="fas fa-graduation-cap"></i>
                        <div class="info-label">Program</div>
                        <div class="info-value"><?php echo htmlspecialchars($row['program_name']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-layer-group"></i>
                        <div class="info-label">Year Level</div>
                        <div class="info-value"><?php echo htmlspecialchars($row['year_level']); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-calendar-alt"></i>
                        <div class="info-label">Enrolled Since</div>
                        <div class="info-value"><?php echo date('F d, Y', strtotime($row['enrollment_date'])); ?></div>
                    </div>
                    
                    <div class="info-item">
                        <i class="fas fa-check-circle"></i>
                        <div class="info-label">Status</div>
                        <div class="info-value"><?php echo ucfirst(htmlspecialchars($row['status'])); ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <div class="info-label">Member Since</div>
                        <div class="info-value"><?php echo date('F d, Y', strtotime($row['created_at'])); ?></div>
                    </div>
                </div>
            <?php
            }
            ?>
        </div>
    </div>
</body>
</html>