<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_username = $_SESSION['admin_username'];

$total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'] ?? 0;
$total_companies = $conn->query("SELECT COUNT(*) as count FROM companies")->fetch_assoc()['count'] ?? 0;
$total_exams = $conn->query("SELECT COUNT(*) as count FROM results")->fetch_assoc()['count'] ?? 0;

$avg_query = $conn->query("SELECT AVG((score/15)*100) as avg_score FROM results");
$avg_score = round($avg_query->fetch_assoc()['avg_score'] ?? 0, 2);

$recent_tests = $conn->query("
    SELECT r.score, r.percentage, r.pass_fail_status, r.timestamp, 
           s.full_name, s.current_year, s.division, s.degree, c.company_name 
    FROM results r 
    JOIN students s ON r.student_id = s.id 
    JOIN companies c ON r.job_id = c.id 
    ORDER BY r.timestamp DESC LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Smart Placement</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; margin: 0; display: flex; color: #333; }
        
        .sidebar { width: 260px; background: #0b1120; min-height: 100vh; padding: 20px 0; color: #fff; position: fixed; }
        .sidebar-brand { text-align: center; font-size: 22px; font-weight: 700; margin-bottom: 40px; color: #1877f2; }
        .nav-link { display: block; padding: 15px 25px; color: #94a3b8; text-decoration: none; font-size: 15px; transition: 0.3s; border-left: 4px solid transparent; }
        .nav-link:hover, .nav-link.active { background: #1e293b; color: #fff; border-left: 4px solid #1877f2; }
        .nav-link i { margin-right: 15px; width: 20px; text-align: center; }
        
        .main-content { flex: 1; margin-left: 260px; padding: 30px 40px; }
        .top-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; background: #fff; padding: 15px 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; border-bottom: 4px solid #1877f2; }
        .stat-card.green { border-bottom-color: #28a745; }
        .stat-card.orange { border-bottom-color: #fd7e14; }
        .stat-card.purple { border-bottom-color: #6f42c1; }
        .stat-info h3 { margin: 0; font-size: 32px; color: #0b2046; }
        .stat-info p { margin: 5px 0 0 0; color: #666; font-size: 14px; font-weight: 600; text-transform: uppercase; }
        .stat-icon { font-size: 40px; color: #e2e8f0; }
        
        .table-container { background: #fff; border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #f8fafc; color: #475569; padding: 15px; text-align: left; font-size: 14px; text-transform: uppercase; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        .badge { padding: 5px 10px; border-radius: 5px; font-size: 12px; font-weight: bold; color: white; }
        .badge-pass { background: #28a745; }
        .badge-fail { background: #dc3545; }
        .class-badge { background: #eef2f7; color: #1877f2; padding: 2px 8px; border-radius: 4px; font-weight: bold; font-size: 12px; }
    </style>
</head>
<body>

   <div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-user-shield"></i> Admin Panel
    </div>
    <a href="admin_dashboard.php" class="nav-link active"><i class="fas fa-home"></i> Dashboard</a>
    <a href="manage_students.php" class="nav-link"><i class="fas fa-users"></i> Manage Students</a>
    <a href="manage_companies.php" class="nav-link"><i class="fas fa-building"></i> Manage Companies</a>
    <a href="manage_questions.php" class="nav-link"><i class="fas fa-file-alt"></i> Question Bank</a>
    
    <a href="admin_logout.php" class="nav-link" style="margin-top: auto;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

    <div class="main-content">
        <div class="top-header">
            <h2 style="margin: 0; color: #0b2046;">Overview</h2>
            <div style="text-align: right;">
                <span style="font-weight: 600; color: #e11515; font-size: 14px; text-transform: uppercase;">WELCOME TO DAYANAND COMMERCE COLLEGE LATUR</span>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <h3><?php echo $total_students; ?></h3>
                    <p>Total Students</p>
                </div>
                <i class="fas fa-user-graduate stat-icon" style="color:#dbeafe;"></i>
            </div>
            <div class="stat-card green">
                <div class="stat-info">
                    <h3><?php echo $total_companies; ?></h3>
                    <p>Companies</p>
                </div>
                <i class="fas fa-building stat-icon" style="color:#dcfce7;"></i>
            </div>
            <div class="stat-card orange">
                <div class="stat-info">
                    <h3><?php echo $total_exams; ?></h3>
                    <p>Exams Given</p>
                </div>
                <i class="fas fa-laptop-code stat-icon" style="color:#ffedd5;"></i>
            </div>
            <div class="stat-card purple">
                <div class="stat-info">
                    <h3><?php echo $avg_score; ?>%</h3>
                    <p>Avg. College Score</p>
                </div>
                <i class="fas fa-chart-line stat-icon" style="color:#f3e8ff;"></i>
            </div>
        </div>

        <div class="table-container">
            <h3 style="margin: 0 0 15px 0; color: #0b2046;"><i class="fas fa-history"></i> Recent Student Assessments</h3>
            <?php if($recent_tests && $recent_tests->num_rows > 0): ?>
                <table>
    <thead>
        <tr>
            <th>Student Name & Degree</th> <th>Class & Div</th> 
            <th>Target Company</th>
            <th>Score</th>
            <th>Percentage</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $recent_tests->fetch_assoc()): ?>
            <tr>
                <td style="font-weight: 600;">
                    <?php echo htmlspecialchars($row['full_name']); ?>
                    <br>
                    <small style="color: #666; font-weight: 400; font-size: 11px;">
                        <i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($row['degree'] ?? 'Not Set'); ?>
                    </small>
                </td>
                
                <td>
                    <span class="class-badge"><?php echo $row['current_year']; ?></span>
                    <span style="font-weight: bold; margin-left: 5px;">Div <?php echo $row['division']; ?></span>
                </td>

                <td><?php echo htmlspecialchars($row['company_name']); ?></td>
                <td><b><?php echo $row['score']; ?></b>/15</td>
                
                <?php $correct_percentage = ($row['score'] / 15) * 100; ?>
                <td style="color: #1877f2; font-weight: bold;"><?php echo number_format($correct_percentage, 2); ?>%</td>
                
                <td>
                    <?php if($row['score'] >= 10 || strtolower($row['pass_fail_status']) == 'passed'): ?>
                        <span class="badge badge-pass">PASS</span>
                    <?php else: ?>
                        <span class="badge badge-fail">FAIL</span>
                    <?php endif; ?>
                </td>
                
                <td style="font-size: 13px; color: #666;"><?php echo date('d M Y, h:i A', strtotime($row['timestamp'])); ?></td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>
</html>
</body>
                <?php else: ?>
                    <p style="color: #666; font-size: 14px;">No assessments found.</p>
                <?php endif; ?>
        </div>
    </div>