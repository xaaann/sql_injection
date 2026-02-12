<?php
session_start();
include("connect.php");

// ✅ SECURE: Proper authentication check
if(!isset($_SESSION['email']) || !isset($_SESSION['user_id'])){
    header("Location: index.php");
    exit();
}

// ✅ SECURE: Check if user has admin role
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT is_admin FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    header("Location: homepage.php");
    exit();
}

$user = $result->fetch_assoc();

// Check if is_admin column exists and if user is admin
if(!isset($user['is_admin']) || $user['is_admin'] != 1){
    // Redirect non-admin users
    echo "<script>alert('Access Denied! Admin privileges required.'); window.location='homepage.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SECURE</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
            padding-top: 80px;
        }
        
        .security-banner {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: #00c851;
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
        }
        
        .header h1 {
            color: #667eea;
            font-size: 2rem;
            margin-bottom: 15px;
        }
        
        .header-actions {
            display: flex;
            gap: 15px;
            margin-top: 15px;
        }
        
        .btn {
            padding: 10px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s;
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
            background: #ff4757;
            color: white;
        }
        
        .btn-logout:hover {
            background: #ff3838;
        }
        
        .security-notice {
            background: #d4edda;
            border-left: 4px solid #00c851;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .security-notice strong {
            color: #00c851;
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
            color: #667eea;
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
            color: #667eea;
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
            background: #f0f0ff;
        }
        
        .email-cell {
            color: #667eea;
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
    </style>
</head>
<body>
    <div class="security-banner">
        ✅ SECURE ADMIN PANEL - ADMIN ACCESS ONLY ✅
    </div>
    
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-user-shield"></i> Admin Dashboard</h1>
            <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['email']); ?></strong> (Admin)</p>
            <div class="header-actions">
                <a href="homepage.php" class="btn btn-home">
                    <i class="fas fa-home"></i> Home
                </a>
                <a href="logout.php" class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
        
        <div class="security-notice">
            <strong><i class="fas fa-shield-alt"></i> SECURITY FEATURES:</strong> 
            ✅ Admin role verification required | ✅ Prepared statements prevent SQL injection | ✅ Access control enforced
        </div>
        
        <?php
        // ✅ SECURE: Using prepared statements
        $stmt = $conn->prepare("SELECT COUNT(*) as total FROM users");
        $stmt->execute();
        $total_students = $stmt->get_result()->fetch_assoc()['total'];
        
        $stmt = $conn->prepare("SELECT COUNT(*) as enrolled FROM enrollments WHERE status='active'");
        $stmt->execute();
        $total_enrolled = $stmt->get_result()->fetch_assoc()['enrolled'];
        
        $stmt = $conn->prepare("SELECT COUNT(*) as programs FROM programs");
        $stmt->execute();
        $total_programs = $stmt->get_result()->fetch_assoc()['programs'];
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
                    // ✅ SECURE: Using prepared statements
                    $stmt = $conn->prepare("
                        SELECT users.id, users.firstName, users.lastName, users.email, 
                               programs.program_name, programs.program_code, 
                               enrollments.year_level, enrollments.enrollment_date, 
                               enrollments.status
                        FROM users
                        LEFT JOIN enrollments ON users.id = enrollments.user_id
                        LEFT JOIN programs ON enrollments.program_id = programs.id
                        ORDER BY users.id DESC
                    ");
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    if($result && $result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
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