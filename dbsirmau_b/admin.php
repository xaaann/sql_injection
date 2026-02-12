<?php
session_start();
include("connect.php");

// ⚠️ VULNERABILITY: No proper authentication check!
// Anyone who reaches this page can access admin panel
if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - VULNERABLE</title>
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
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .header h1 {
            color: #ff6b6b;
            font-size: 2rem;
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .btn {
            padding: 10px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        
        .btn-home {
            background: #667eea;
            color: white;
        }
        
        .btn-home:hover {
            background: #5568d3;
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
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .stat-card i {
            font-size: 2.5rem;
            color: #ff6b6b;
            margin-bottom: 10px;
        }
        
        .stat-card h3 {
            font-size: 2.5rem;
            color: #333;
            margin: 10px 0;
        }
        
        .stat-card p {
            color: #666;
        }
        
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.2);
            overflow-x: auto;
        }
        
        .table-container h2 {
            color: #ff6b6b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        thead {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
        }
        
        th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }
        
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        
        tbody tr:hover {
            background: #ffe5e5;
        }
        
        .email-cell {
            color: #ff6b6b;
            font-weight: 500;
        }
        
        .status-badge {
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .status-active {
            background: #00c851;
            color: white;
        }
        
        .status-inactive {
            background: #ffbb33;
            color: white;
        }
    </style>
</head>
<body>
    <div class="warning-banner">
        ⚠️ VULNERABLE ADMIN PANEL - NO ROLE VERIFICATION - FOR EDUCATIONAL PURPOSES ONLY ⚠️
    </div>
    
    <div class="container">
        <div class="header">
            <div>
                <h1><i class="fas fa-user-shield"></i> Admin Dashboard</h1>
                <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong></p>
            </div>
            <div class="header-actions">
                <a href="homepage.php" class="btn btn-home">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="logout.php" class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <div class="alert-box">
            <strong><i class="fas fa-exclamation-triangle"></i> CRITICAL SECURITY FLAW:</strong> 
            No admin role verification! ANY logged-in user can access this admin panel. 
            An attacker using SQL injection can bypass login and access sensitive data.
        </div>
        
        <?php
        // Get statistics
        $total_query = "SELECT COUNT(*) as total FROM users";
        $total_result = mysqli_query($conn, $total_query);
        $total_row = mysqli_fetch_assoc($total_result);
        $total_students = $total_row['total'];
        
        $enrolled_query = "SELECT COUNT(*) as enrolled FROM enrollments WHERE status='active'";
        $enrolled_result = mysqli_query($conn, $enrolled_query);
        $enrolled_row = mysqli_fetch_assoc($enrolled_result);
        $total_enrolled = $enrolled_row['enrolled'];
        
        $programs_query = "SELECT COUNT(*) as programs FROM programs";
        $programs_result = mysqli_query($conn, $programs_query);
        $programs_row = mysqli_fetch_assoc($programs_result);
        $total_programs = $programs_row['programs'];
        ?>
        
        <div class="stats">
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <h3><?php echo $total_students; ?></h3>
                <p>Total Students</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-user-check"></i>
                <h3><?php echo $total_enrolled; ?></h3>
                <p>Enrolled Students</p>
            </div>
            <div class="stat-card">
                <i class="fas fa-graduation-cap"></i>
                <h3><?php echo $total_programs; ?></h3>
                <p>Programs Available</p>
            </div>
        </div>
        
        <div class="table-container">
            <h2>
                <i class="fas fa-table"></i> 
                All Student Records
            </h2>
            
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Program</th>
                        <th>Year Level</th>
                        <th>Enrollment Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // ⚠️ VULNERABILITY: Direct query without proper access control
                    $query = "SELECT users.id, users.firstName, users.lastName, users.email, 
                               programs.program_name, programs.program_code, 
                               enrollments.year_level, enrollments.enrollment_date, 
                               enrollments.status
                        FROM users
                        LEFT JOIN enrollments ON users.id = enrollments.user_id
                        LEFT JOIN programs ON enrollments.program_id = programs.id
                        ORDER BY users.id DESC";
                    
                    $result = mysqli_query($conn, $query);
                    
                    if($result && mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                            echo "<tr>";
                            echo "<td><strong>#" . htmlspecialchars($row['id']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['firstName'] . ' ' . $row['lastName']) . "</td>";
                            echo "<td class='email-cell'>" . htmlspecialchars($row['email']) . "</td>";
                            
                            if($row['program_name']){
                                echo "<td>" . htmlspecialchars($row['program_name']) . " (" . htmlspecialchars($row['program_code']) . ")</td>";
                                echo "<td>" . htmlspecialchars($row['year_level']) . "</td>";
                                echo "<td>" . date('M d, Y', strtotime($row['enrollment_date'])) . "</td>";
                                echo "<td><span class='status-badge status-active'>" . ucfirst(htmlspecialchars($row['status'])) . "</span></td>";
                            } else {
                                echo "<td colspan='4' style='color: #999;'>Not enrolled</td>";
                            }
                            
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center; padding: 30px;'>No students found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>