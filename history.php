<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$columns_to_check = [
    "total_questions" => "INT DEFAULT 15",
    "percentage" => "DECIMAL(5,2) DEFAULT 0.00",
    "pass_fail_status" => "VARCHAR(50) DEFAULT 'Pending'",
    "weak_skills" => "TEXT"
];

foreach ($columns_to_check as $col_name => $col_type) {
    $check = $conn->query("SHOW COLUMNS FROM results LIKE '$col_name'");
    if ($check && $check->num_rows == 0) {
        $conn->query("ALTER TABLE results ADD COLUMN $col_name $col_type");
    }
}

$sql = "SELECT r.*, c.company_name, c.job_role 
        FROM results r 
        JOIN companies c ON r.job_id = c.id 
        WHERE r.student_id = $student_id 
        ORDER BY r.timestamp DESC";
$history_query = $conn->query($sql);

$stats_query = $conn->query("SELECT COUNT(id) as total_exams, MAX((score/15)*100) as highest_score, AVG((score/15)*100) as avg_score FROM results WHERE student_id = $student_id");
$stats = $stats_query->fetch_assoc();

$total_exams = $stats['total_exams'] ?? 0;
$highest_score = $stats['highest_score'] ? round($stats['highest_score']) . '%' : '0%';
$avg_score = $stats['avg_score'] ? round($stats['avg_score']) . '%' : '0%';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Assessment History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f0f2f5; margin: 0; padding: 0; }
        .history-navbar { background: #002D62; padding: 15px 40px; color: white; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .stat-card { background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); text-align: center; flex: 1; }
        .history-table { width: 100%; background: #fff; border-radius: 10px; overflow: hidden; border-collapse: collapse; margin-top: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        .history-table th { background: #eef2f6; color: #333; padding: 15px; text-align: left; }
        .history-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .btn-back { background: #1877f2; color: #fff; text-decoration: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; }
        .badge { padding: 5px 10px; border-radius: 5px; color: #fff; font-size: 12px; font-weight: bold; display: inline-block; min-width: 50px; text-align: center; }
    </style>
</head>
<body>

    <div class="history-navbar">
        <h2 style="margin: 0;"><i class="fas fa-history"></i> My Performance Record</h2>
        <a href="dashboard.php" class="btn-back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>

    <div class="container">
        
        <div style="display: flex; gap: 20px; margin-bottom: 30px;">
            <div class="stat-card" style="border-bottom: 4px solid #1877f2;">
                <h3 style="margin:0; color:#666; font-size:14px;">Total Exams</h3>
                <p style="margin:10px 0 0; font-size:30px; font-weight:bold; color:#002D62;"><?php echo $total_exams; ?></p>
            </div>
            <div class="stat-card" style="border-bottom: 4px solid #28a745;">
                <h3 style="margin:0; color:#666; font-size:14px;">Highest Score</h3>
                <p style="margin:10px 0 0; font-size:30px; font-weight:bold; color:#28a745;"><?php echo $highest_score; ?></p>
            </div>
            <div class="stat-card" style="border-bottom: 4px solid #ffc107;">
                <h3 style="margin:0; color:#666; font-size:14px;">Average Score</h3>
                <p style="margin:10px 0 0; font-size:30px; font-weight:bold; color:#333;"><?php echo $avg_score; ?></p>
            </div>
        </div>

        <?php if($history_query && $history_query->num_rows > 0): ?>
            <table class="history-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Company</th>
                        <th>Role</th>
                        <th>Score</th>
                        <th>%</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $history_query->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('d M Y', strtotime($row['timestamp'])); ?></td> 
                            
                            <td style="font-weight:bold;"><?php echo htmlspecialchars($row['company_name']); ?></td>
                            
                            <td><?php echo htmlspecialchars($row['job_role']); ?></td>
                            
                            <td><b><?php echo $row['score']; ?></b>/15</td>
                            
                            <td>
                                <?php 
                                    $correct_percentage = ($row['score'] / 15) * 100; 
                                    echo number_format($correct_percentage, 2) . '%'; 
                                ?>
                            </td>

                            <td>
                                <?php if($row['score'] >= 10 || strtolower($row['pass_fail_status']) == 'passed'): ?>
                                    <span class="badge" style="background:#28a745;">Pass</span>
                                <?php else: ?>
                                    <span class="badge" style="background:#dc3545;">Fail</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div style="text-align:center; padding:50px; background:#fff; border-radius:10px;">
                <h3>No Assessment Given Yet!</h3>
                <p style="color: #666;">Go to the dashboard and take an assessment to see your history here.</p>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>