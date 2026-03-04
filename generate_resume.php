<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

$stu_query = $conn->query("SELECT * FROM students WHERE id = $student_id");
$student = $stu_query->fetch_assoc();

$res_query = $conn->query("
    SELECT r.score, r.percentage, r.pass_fail_status, r.timestamp, c.company_name 
    FROM results r 
    LEFT JOIN companies c ON r.job_id = c.id 
    WHERE r.student_id = $student_id 
    ORDER BY r.timestamp DESC LIMIT 1
");
$latest_result = $res_query->num_rows > 0 ? $res_query->fetch_assoc() : null;

$skills_array = array_map('trim', explode(',', $student['technical_skills'] ?? 'Not Updated'));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($student['full_name']); ?> - Resume</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background: #cbd5e1; display: flex; justify-content: center; padding: 40px 20px; color: #1e293b; }
        
        .resume-page {
            background: #fff; width: 100%; max-width: 850px; min-height: 1122px;
            padding: 50px 60px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); border-radius: 8px; position: relative;
        }

        .r-header { border-bottom: 2px solid #0f172a; padding-bottom: 20px; margin-bottom: 25px; }
        .r-header h1 { font-size: 36px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 1px; }
        .r-header h3 { font-size: 18px; color: #2563eb; font-weight: 600; margin-top: 5px; }
        .contact-info { display: flex; gap: 20px; margin-top: 15px; font-size: 14px; color: #475569; }
        .contact-info span { display: flex; align-items: center; gap: 8px; }

        .section { margin-bottom: 25px; }
        .section-title { 
            font-size: 18px; font-weight: 700; color: #0f172a; text-transform: uppercase; 
            margin-bottom: 15px; display: flex; align-items: center; gap: 10px;
        }
        .section-title i { color: #2563eb; }
        .section-title::after { content: ''; flex: 1; height: 1px; background: #e2e8f0; margin-left: 10px; }

        .edu-item { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .edu-left h4 { font-size: 16px; font-weight: 700; color: #1e293b; }
        .edu-left p { font-size: 14px; color: #64748b; margin-top: 3px; }
        .edu-right { text-align: right; }
        .edu-right h4 { font-size: 16px; font-weight: 700; color: #2563eb; }
        .edu-right p { font-size: 14px; color: #64748b; margin-top: 3px; font-weight: 600; }

        .skills-container { display: flex; flex-wrap: wrap; gap: 10px; }
        .skill-tag { background: #f1f5f9; border: 1px solid #e2e8f0; padding: 6px 14px; border-radius: 6px; font-size: 13px; font-weight: 600; color: #334155; }

        .project-text { font-size: 14px; line-height: 1.6; color: #334155; text-align: justify; }

        .ai-badge { 
            background: #f0fdf4; border: 1px solid #bbf7d0; padding: 20px; border-radius: 10px; 
            display: flex; align-items: center; justify-content: space-between; margin-top: 30px;
        }
        .ai-left h4 { color: #166534; font-size: 16px; margin-bottom: 5px; display: flex; align-items: center; gap: 8px; }
        .ai-left p { color: #15803d; font-size: 13px; }
        .score-circle { 
            background: #22c55e; color: white; width: 60px; height: 60px; 
            border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            font-size: 18px; font-weight: bold; border: 4px solid #dcfce7;
        }
        .score-circle.fail { background: #ef4444; border-color: #fee2e2; }
        .ai-left h4.fail-text { color: #b91c1c; }
        .ai-left p.fail-text { color: #b91c1c; }
        .ai-badge.fail-bg { background: #fef2f2; border-color: #fecaca; }

        .btn-print {
            position: fixed; bottom: 30px; right: 30px; background: #2563eb; color: white;
            padding: 15px 30px; border-radius: 50px; font-size: 16px; font-weight: 700;
            border: none; cursor: pointer; box-shadow: 0 10px 20px rgba(37,99,235,0.3); transition: 0.3s;
        }
        .btn-print:hover { background: #1d4ed8; transform: translateY(-3px); }

        @media print {
            body { background: white; padding: 0; }
            .resume-page { box-shadow: none; border-radius: 0; padding: 0; max-width: 100%; width: 100%; }
            .no-print { display: none !important; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
            @page { margin: 0.5cm; size: A4 portrait; }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="btn-print no-print"><i class="fas fa-file-pdf"></i> Download PDF</button>

    <div class="resume-page">
        
        <div class="r-header">
            <h1><?php echo htmlspecialchars($student['full_name']); ?></h1>
            <h3><?php echo htmlspecialchars($student['preferred_job_type'] ?? 'Software Professional'); ?></h3>
            <div class="contact-info">
                <span><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($student['email']); ?></span>
                <span><i class="fas fa-map-marker-alt"></i> Dayanand Commerce College, Latur</span>
                <span><i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($student['degree'] ?? 'Not Updated'); ?></span>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title"><i class="fas fa-university"></i> Education Details</h2>
            <div class="edu-item">
                <div class="edu-left">
                    <h4><?php echo htmlspecialchars($student['degree'] ?? 'Degree Not Set'); ?> in <?php echo htmlspecialchars($student['specialization'] ?? 'Specialization Not Set'); ?></h4>
                    <p>Dayanand Commerce College, Latur | <?php echo htmlspecialchars($student['current_year'] ?? 'N/A'); ?> (Div <?php echo htmlspecialchars($student['division'] ?? '-'); ?>)</p>
                </div>
                <div class="edu-right">
                    <h4>CGPA: <?php echo htmlspecialchars($student['cgpa'] ?? 'N/A'); ?></h4>
                    <p>Passing: <?php echo htmlspecialchars($student['passing_year'] ?? 'N/A'); ?></p>
                </div>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title"><i class="fas fa-laptop-code"></i> Technical Skills</h2>
            <div class="skills-container">
                <?php foreach($skills_array as $skill): ?>
                    <?php if(!empty($skill)): ?>
                        <span class="skill-tag"><?php echo htmlspecialchars($skill); ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="section">
            <h2 class="section-title"><i class="fas fa-project-diagram"></i> Key Projects & Experience</h2>
            <p class="project-text">
                <b>Academic Projects:</b><br>
                <?php echo nl2br(htmlspecialchars($student['projects'] ?? 'Projects details not updated yet.')); ?>
            </p>
            <p class="project-text" style="margin-top: 15px;">
                <b>Internship Experience:</b> <?php echo htmlspecialchars($student['internship_exp'] ?? '0'); ?> Months
            </p>
        </div>

        <?php if($latest_result): ?>
            <?php $is_pass = ($latest_result['pass_fail_status'] == 'PASS' || $latest_result['score'] >= 10); ?>
            <div class="ai-badge <?php echo !$is_pass ? 'fail-bg' : ''; ?>">
                <div class="ai-left">
                    <h4 class="<?php echo !$is_pass ? 'fail-text' : ''; ?>">
                        <i class="fas <?php echo $is_pass ? 'fa-shield-check' : 'fa-exclamation-triangle'; ?>"></i> 
                        SmartPlacement Assessment Record
                    </h4>
                    <p class="<?php echo !$is_pass ? 'fail-text' : ''; ?>">
                        Tested for <b><?php echo htmlspecialchars($latest_result['company_name']); ?></b> on <?php echo date('d M Y', strtotime($latest_result['timestamp'])); ?>
                        <br>
                        Status: <b><?php echo $is_pass ? 'Cleared Technically' : 'Needs Improvement'; ?></b>
                    </p>
                </div>
                <div class="score-circle <?php echo !$is_pass ? 'fail' : ''; ?>">
                    <?php echo round($latest_result['percentage']); ?>%
                </div>
            </div>
        <?php else: ?>
            <div class="ai-badge" style="background: #f8fafc; border-color: #e2e8f0;">
                <div class="ai-left">
                    <h4 style="color: #475569;"><i class="fas fa-info-circle"></i> Assessment Pending</h4>
                    <p style="color: #64748b;">This student has not taken any placement assessment yet.</p>
                </div>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>