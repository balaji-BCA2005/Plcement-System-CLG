<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    
    $conn->query("DELETE FROM students WHERE id = $del_id");
    $conn->query("DELETE FROM results WHERE student_id = $del_id");
    
    header("Location: manage_students.php?msg=deleted");
    exit();
}

$students = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Students - Admin Panel</title>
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
        .top-header { background: #fff; padding: 20px 30px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; border-left: 5px solid #1877f2; }
        
        .table-container { background: #fff; border-radius: 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #f8fafc; color: #475569; padding: 15px; text-align: left; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        
        .badge-skill { background: #eef2f7; color: #1877f2; padding: 4px 8px; border-radius: 6px; font-size: 12px; font-weight: 600; display: inline-block; margin: 2px; border: 1px solid #d1e3fb; }
        .btn-delete { background: #fee2e2; color: #ef4444; padding: 8px 15px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; transition: 0.3s; display: inline-block; }
        .btn-delete:hover { background: #ef4444; color: #fff; }
        .alert-success { background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-user-shield"></i> Admin Panel</div>
        <a href="admin_dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
        <a href="manage_students.php" class="nav-link active"><i class="fas fa-users"></i> Manage Students</a>
        <a href="manage_companies.php" class="nav-link"><i class="fas fa-building"></i> Manage Companies</a>
        <a href="manage_questions.php" class="nav-link"><i class="fas fa-file-alt"></i> Question Bank</a>
        <a href="admin_logout.php" class="nav-link" style="margin-top: auto;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div class="top-header">
            <h2 style="margin: 0; color: #0b2046;"><i class="fas fa-users"></i> Manage Registered Students</h2>
            <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">View student details, skills, and manage their accounts.</p>
        </div>

        <?php if(isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert-success"><i class="fas fa-check-circle"></i> Student record and their test history deleted successfully.</div>
        <?php endif; ?>

        <div class="table-container">
            <?php if($students->num_rows > 0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Student Info</th>
                            <th>Degree & CGPA</th>
                            <th>Technical Skills</th>
                            <th>Target Role</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $students->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div style="font-weight: 700; color: #0b2046; font-size: 15px;"><?php echo htmlspecialchars($row['full_name'] ?? 'N/A'); ?></div>
                                    <div style="font-size: 12px; color: #666;"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($row['email']); ?></div>
                                </td>
                                <td>
                                    <div style="font-weight: 600; color: #333;"><?php echo htmlspecialchars($row['degree'] ?? 'Not Updated'); ?></div>
                                    <div style="font-size: 13px; color: #28a745; font-weight: 800;">CGPA: <?php echo htmlspecialchars($row['cgpa'] ?? '0.0'); ?></div>
                                </td>
                                <td style="max-width: 250px;">
                                    <?php 
                                        if(!empty($row['technical_skills'])) {
                                            $skills = explode(',', $row['technical_skills']);
                                            foreach(array_slice($skills, 0, 3) as $skill) {
                                                if(trim($skill) != '') echo "<span class='badge-skill'>".htmlspecialchars(trim($skill))."</span>";
                                            }
                                            if(count($skills) > 3) echo "<span style='font-size:12px; color:#888; font-weight:bold;'> +more</span>";
                                        } else {
                                            echo "<span style='color:#999; font-size:13px;'>Profile Incomplete</span>";
                                        }
                                    ?>
                                </td>
                                <td style="font-weight: 600; color: #555; font-size: 14px;">
                                    <?php echo htmlspecialchars($row['preferred_job_type'] ?? 'Not Set'); ?>
                                </td>
                                <td>
                                    <a href="manage_students.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('WARNING: Are you sure you want to delete this student? All their data and test history will be permanently lost!');">
                                        <i class="fas fa-trash-alt"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="text-align: center; padding: 40px;">
                    <i class="fas fa-user-graduate" style="font-size: 50px; color: #e2e8f0; margin-bottom: 15px;"></i>
                    <h3 style="color: #475569; margin: 0;">No Students Registered Yet</h3>
                    <p style="color: #94a3b8;">When students register on the portal, they will appear here.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>