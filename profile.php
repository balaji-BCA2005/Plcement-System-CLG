<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$check_year = $conn->query("SHOW COLUMNS FROM students LIKE 'current_year'");
if ($check_year->num_rows == 0) {
    $conn->query("ALTER TABLE students ADD COLUMN current_year VARCHAR(20) DEFAULT 'Not Set'");
}

$check_div = $conn->query("SHOW COLUMNS FROM students LIKE 'division'");
if ($check_div->num_rows == 0) {
    $conn->query("ALTER TABLE students ADD COLUMN division VARCHAR(10) DEFAULT 'Not Set'");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $full_name = $conn->real_escape_string($_POST['full_name']);
    $degree = strtoupper($conn->real_escape_string($_POST['degree']));
    $specialization = $conn->real_escape_string($_POST['specialization']);
    $cgpa = $_POST['cgpa'];
    $passing_year = $_POST['passing_year'];
    
    $current_year = $conn->real_escape_string($_POST['current_year'] ?? 'Not Set');
    $division = $conn->real_escape_string($_POST['division'] ?? 'Not Set');
    
    $technical_skills = strtoupper($conn->real_escape_string($_POST['technical_skills']));
    $projects = $conn->real_escape_string($_POST['projects']);
    $internship_exp = $_POST['internship_exp'];
    $job_type = $conn->real_escape_string($_POST['preferred_job_type']);

    $sql = "UPDATE students SET 
            full_name='$full_name',
            degree='$degree', specialization='$specialization', cgpa='$cgpa', 
            passing_year='$passing_year', current_year='$current_year', division='$division',
            technical_skills='$technical_skills', 
            projects='$projects', internship_exp='$internship_exp', 
            preferred_job_type='$job_type' 
            WHERE id=$student_id";

    if ($conn->query($sql)) {
        $_SESSION['full_name'] = $full_name;
        echo "<script>alert('Profile Updated Successfully!'); window.location.href='dashboard.php';</script>";
        exit();
    } else {
        $error = "Error updating profile: " . $conn->error;
    }
}

$user_query = $conn->query("SELECT * FROM students WHERE id = $student_id");
$current_data = $user_query->fetch_assoc();

$full_name = $current_data['full_name'] ?? "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Smart Placement</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body {
            background-color: #f8fafc;
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; padding: 40px 20px; color: #334155;
        }

        .profile-container {
            background: #ffffff;
            width: 100%; max-width: 850px;
            padding: 50px; border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.04), 0 1px 3px rgba(0,0,0,0.05);
            border: 1px solid #f1f5f9;
        }

        .header-section { text-align: center; margin-bottom: 40px; }
        .header-section h2 { color: #0f172a; font-size: 32px; font-weight: 800; margin-bottom: 8px; letter-spacing: -0.5px; }
        .header-section p { color: #64748b; font-size: 15px; font-weight: 500; }
        .avatar-icon { 
            width: 70px; height: 70px; background: #e0e7ff; color: #4338ca; 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            font-size: 30px; margin: 0 auto 15px auto; box-shadow: 0 10px 20px rgba(67, 56, 202, 0.1);
        }

        .alert { padding: 14px; border-radius: 12px; text-align: center; margin-bottom: 25px; font-weight: 600; font-size: 14px; }
        .alert-error { background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; }
        
        .full-width { grid-column: span 2; }
        @media (max-width: 768px) { .form-grid { grid-template-columns: 1fr; } .full-width { grid-column: span 1; } }

        .input-group { display: flex; flex-direction: column; }
        .input-group label { font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .input-group input, .input-group select, .input-group textarea {
            width: 100%; padding: 14px 16px;
            background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 12px; font-size: 15px; color: #0f172a;
            transition: all 0.3s ease; outline: none; font-weight: 500;
        }
        
        .input-group select { appearance: none; cursor: pointer; background-image: url("data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%2394a3b8%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E"); background-repeat: no-repeat, repeat; background-position: right .7em top 50%, 0 0; background-size: .65em auto, 100%; }
        
        .input-group textarea { resize: vertical; min-height: 100px; line-height: 1.6; }

        .input-group input:focus, .input-group select:focus, .input-group textarea:focus {
            background: #ffffff; border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        .highlight-input input { border-color: #cbd5e1; background: #f0f9ff; color: #0369a1; }
        .highlight-input input:focus { border-color: #0ea5e9; box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1); }

        .action-group { grid-column: 1 / -1; display: flex; gap: 16px; margin-top: 20px; }
        
        .btn {
            padding: 16px 24px; border-radius: 12px; font-size: 16px; font-weight: 700;
            cursor: pointer; transition: 0.3s all; text-align: center; display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: none; text-decoration: none;
        }
        
        .btn-cancel { flex: 1; background: #f1f5f9; color: #64748b; }
        .btn-cancel:hover { background: #e2e8f0; color: #0f172a; }
        
        .btn-save { flex: 2; background: #2563eb; color: #ffffff; box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2); }
        .btn-save:hover { background: #1d4ed8; transform: translateY(-2px); box-shadow: 0 15px 25px rgba(37, 99, 235, 0.3); }

        .section-title { grid-column: 1 / -1; font-size: 18px; font-weight: 800; color: #0f172a; margin-top: 15px; margin-bottom: -5px; border-bottom: 2px solid #f1f5f9; padding-bottom: 10px; }
    </style>
</head>
<body>

<div class="profile-container">
    
    <div class="header-section">
        <div class="avatar-icon"><i class="fas fa-user-astronaut"></i></div>
        <h2>Professional Identity</h2>
        <p>Complete your profile to unlock AI-driven job matches.</p>
    </div>

    <?php if(isset($error)): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST" class="form-grid">
        
        <div class="section-title">Personal Details</div>

        <div class="input-group full-width">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($current_data['full_name'] ?? ''); ?>" required placeholder="Enter your full name">
        </div>

        <div class="section-title">Academic Background</div>

        <div class="input-group">
            <label>Degree</label>
            <select name="degree" required>
                <?php $deg = $current_data['degree'] ?? ''; ?>
                <option value="BCA" <?php echo ($deg == 'BCA') ? 'selected' : ''; ?>>BCA</option>
                <option value="MCA" <?php echo ($deg == 'MCA') ? 'selected' : ''; ?>>MCA</option>
                <option value="B.TECH" <?php echo ($deg == 'B.TECH') ? 'selected' : ''; ?>>B.TECH</option>
                <option value="BSC IT" <?php echo ($deg == 'BSC IT') ? 'selected' : ''; ?>>BSC IT</option>
                <option value="M.TECH" <?php echo ($deg == 'M.TECH') ? 'selected' : ''; ?>>M.TECH</option>
                <option value="B.E." <?php echo ($deg == 'B.E.') ? 'selected' : ''; ?>>B.E.</option>
                <option value="BSC CS" <?php echo ($deg == 'BSC CS') ? 'selected' : ''; ?>>BSC CS</option>
                <option value="MSC IT" <?php echo ($deg == 'MSC IT') ? 'selected' : ''; ?>>MSC IT</option>
                <option value="MSC CS" <?php echo ($deg == 'MSC CS') ? 'selected' : ''; ?>>MSC CS</option>
            </select>
        </div>

        <div class="input-group">
            <label>Specialization</label>
            <input type="text" name="specialization" value="<?php echo htmlspecialchars($current_data['specialization'] ?? ''); ?>" placeholder="e.g. Computer Science" required>
        </div>

        <div class="input-group">
            <label>Current Year</label>
            <select name="current_year" required>
                <?php $yr = $current_data['current_year'] ?? ''; ?>
                <option value="First Year" <?php echo ($yr == 'First Year') ? 'selected' : ''; ?>>First Year (FY)</option>
                <option value="Second Year" <?php echo ($yr == 'Second Year') ? 'selected' : ''; ?>>Second Year (SY)</option>
                <option value="Third Year" <?php echo ($yr == 'Third Year') ? 'selected' : ''; ?>>Third Year (TY)</option>
                <option value="Final Year" <?php echo ($yr == 'Final Year') ? 'selected' : ''; ?>>Final Year</option>
            </select>
        </div>

        <div class="input-group">
            <label>Division</label>
            <select name="division" required>
                <?php $div = $current_data['division'] ?? ''; ?>
                <option value="A" <?php echo ($div == 'A') ? 'selected' : ''; ?>>Div A</option>
                <option value="B" <?php echo ($div == 'B') ? 'selected' : ''; ?>>Div B</option>
                <option value="C" <?php echo ($div == 'C') ? 'selected' : ''; ?>>Div C</option>
                <option value="D" <?php echo ($div == 'D') ? 'selected' : ''; ?>>Div D</option>
            </select>
        </div>

        <div class="input-group">
            <label>Current CGPA</label>
            <input type="number" step="0.01" name="cgpa" value="<?php echo htmlspecialchars($current_data['cgpa'] ?? ''); ?>" placeholder="e.g. 8.5" required>
        </div>

        <div class="input-group">
            <label>Passing Year</label>
            <input type="number" name="passing_year" value="<?php echo htmlspecialchars($current_data['passing_year'] ?? ''); ?>" placeholder="e.g. 2026" required>
        </div>

        <div class="section-title">Skills & Experience</div>

        <div class="input-group full-width highlight-input">
            <label>Technical Skills (Comma Separated)</label>
            <input type="text" name="technical_skills" value="<?php echo htmlspecialchars($current_data['technical_skills'] ?? ''); ?>" placeholder="e.g. PYTHON, REACT, SQL" required>
        </div>

        <div class="input-group full-width">
            <label>Key Projects</label>
            <textarea name="projects" placeholder="Briefly describe your top 2 projects..." required><?php echo htmlspecialchars($current_data['projects'] ?? ''); ?></textarea>
        </div>

        <div class="input-group">
            <label>Internship (Months)</label>
            <input type="number" name="internship_exp" value="<?php echo htmlspecialchars($current_data['internship_exp'] ?? '0'); ?>" required>
        </div>

        <div class="input-group">
            <label>Target Job Role</label>
            <select name="preferred_job_type" required>
                <?php $role = $current_data['preferred_job_type'] ?? ''; ?>
                <option value="Java Full Stack Developer" <?php echo ($role == 'Java Full Stack Developer') ? 'selected' : ''; ?>>Java Full Stack Developer</option>
                <option value="Python Django Developer" <?php echo ($role == 'Python Django Developer') ? 'selected' : ''; ?>>Python Django Developer</option>
                <option value="PHP Laravel Developer" <?php echo ($role == 'PHP Laravel Developer') ? 'selected' : ''; ?>>PHP Laravel Developer</option>
                <option value="React.js Developer" <?php echo ($role == 'React.js Developer') ? 'selected' : ''; ?>>React.js Developer</option>
                <option value="Data Analyst" <?php echo ($role == 'Data Analyst') ? 'selected' : ''; ?>>Data Analyst</option>
                <option value="SQL Database Developer" <?php echo ($role == 'SQL Database Developer') ? 'selected' : ''; ?>>SQL Database Developer</option>
                <option value="WordPress Developer" <?php echo ($role == 'WordPress Developer') ? 'selected' : ''; ?>>WordPress Developer</option>
            </select>
        </div>

        <div class="action-group">
            <a href="dashboard.php" class="btn btn-cancel">Cancel</a>
            <button type="submit" class="btn btn-save"><i class="fas fa-check-circle"></i> Save Profile</button>
        </div>
        
    </form>
</div>

</body>
</html>