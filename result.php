<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['student_id']) || !isset($_POST['job_id'])) {
    header("Location: dashboard.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$job_id = $_POST['job_id'];
$answers = isset($_POST['ans']) ? $_POST['ans'] : [];

$score = 0;
$weak_skills_array = [];

foreach($answers as $q_id => $selected_opt) {
    $q_query = $conn->query("SELECT correct_option, skill_tag FROM questions WHERE id = $q_id");
    if($q_query->num_rows > 0) {
        $q_data = $q_query->fetch_assoc();
        if($q_data['correct_option'] == $selected_opt) {
            $score++;
        } else {
            $weak_skills_array[] = $q_data['skill_tag'];
        }
    }
}

$percentage = round(($score / 15) * 100, 2);
$status = ($score >= 10) ? 'PASS' : 'FAIL';
$unique_weak_skills = array_unique($weak_skills_array);
$weak_skills_str = !empty($unique_weak_skills) ? implode(', ', $unique_weak_skills) : "None";

$conn->query("INSERT INTO results (student_id, job_id, score, percentage, pass_fail_status, weak_skills) 
              VALUES ($student_id, $job_id, $score, $percentage, '$status', '$weak_skills_str')");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assessment Report | SmartPlacement</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <style>
        :root {
            --pass-color: #2ecc71;
            --fail-color: #e74c3c;
            --primary-blue: #1877f2;
        }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; margin: 0; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
        
        .result-container { background: #fff; width: 90%; max-width: 700px; padding: 50px; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); text-align: center; position: relative; overflow: hidden; }
        
        .result-container::before { content: ""; position: absolute; top: 0; left: 0; width: 100%; height: 10px; background: <?php echo ($status == 'PASS') ? 'var(--pass-color)' : 'var(--fail-color)'; ?>; }

        .status-icon { font-size: 80px; margin-bottom: 20px; color: <?php echo ($status == 'PASS') ? 'var(--pass-color)' : 'var(--fail-color)'; ?>; }
        
        .score-display { font-size: 48px; font-weight: 800; color: #333; margin: 10px 0; }
        .score-display span { font-size: 20px; color: #888; }

        .percentage-bar { background: #eee; height: 12px; border-radius: 10px; margin: 25px 0; overflow: hidden; }
        .fill { height: 100%; width: <?php echo $percentage; ?>%; background: <?php echo ($status == 'PASS') ? 'var(--pass-color)' : 'var(--fail-color)'; ?>; transition: 1s ease-out; }

        .report-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 30px; text-align: left; }
        
        .card { padding: 20px; border-radius: 15px; border: 1px solid #edf2f7; }
        .weak-card { background: #fff5f5; border-left: 5px solid var(--fail-color); }
        .roadmap-card { background: #f0f9ff; border-left: 5px solid var(--primary-blue); grid-column: span 2; }
        
        .card h4 { margin: 0 0 10px 0; font-size: 16px; display: flex; align-items: center; gap: 8px; }
        .card p { margin: 0; font-size: 14px; color: #555; line-height: 1.5; }

        .roadmap-link { display: inline-block; background: var(--primary-blue); color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600; margin-top: 10px; transition: 0.3s; }
        .roadmap-link:hover { background: #0b5ed7; }

        .btn-group { margin-top: 40px; display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; }
        .btn { padding: 15px 25px; border-radius: 12px; text-decoration: none; font-weight: 700; transition: 0.3s; font-size: 15px; cursor: pointer; border: none; display: flex; align-items: center; gap: 8px; }
        .btn-home { background: var(--primary-blue); color: white; box-shadow: 0 10px 20px rgba(24,119,242,0.2); }
        .btn-home:hover { transform: translateY(-3px); background: #0b5ed7; }
        
        .btn-resume { background: var(--pass-color); color: white; box-shadow: 0 10px 20px rgba(46,204,113,0.2); }
        .btn-resume:hover { transform: translateY(-3px); background: #27ae60; }
        
        .motivation { font-style: italic; color: #888; margin-top: 20px; font-size: 13px; }
        
        @media print { .btn-group { display: none; } } 
    </style>
</head>
<body>

    <div class="result-container">
        <div class="status-icon">
            <i class="fas <?php echo ($status == 'PASS') ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
        </div>

        <h2 style="margin: 0; color: #2d3748;">Assessment <?php echo ($status == 'PASS') ? 'Cleared!' : 'Not Cleared'; ?></h2>
        
        <div class="score-display">
            <?php echo $score; ?><span>/15 Questions Correct</span>
        </div>

        <div class="percentage-bar">
            <div class="fill"></div>
        </div>

        <div class="report-grid">
            <div class="card weak-card" style="<?php echo ($status == 'PASS' && $weak_skills_str == 'None') ? 'display:none;' : ''; ?>">
                <h4><i class="fas fa-exclamation-triangle"></i> Focus Areas</h4>
                <p>Mistakes detected in: <b><?php echo $weak_skills_str; ?></b></p>
            </div>

            <div class="card" style="background: #f8fafc;">
                <h4><i class="fas fa-chart-pie"></i> Accuracy</h4>
                <p>You solved <b><?php echo $percentage; ?>%</b> of the assessment accurately.</p>
            </div>

            <div class="card roadmap-card">
                <h4><i class="fas fa-map-signs"></i> Personalized Growth Path</h4>
                <p>
                    <?php 
                        if($score < 10) {
                            echo "<b>The Foundation Stage:</b> You need to strengthen your core logic in <b>$weak_skills_str</b>. We suggest watching 2-3 hours of fundamental tutorials before your next attempt.";
                            echo "<br><a href='https://www.youtube.com/results?search_query=" . urlencode($weak_skills_str . " tutorial") . "' target='_blank' class='roadmap-link'><i class='fab fa-youtube'></i> Watch Free Tutorials</a>";
                        } elseif($score >= 10 && $score <= 13) {
                            echo "<b>The Polishing Stage:</b> Great start! You are industry-ready, but <b>$weak_skills_str</b> might hold you back in HR rounds. Practice coding snippets daily.";
                            echo "<br><a href='https://leetcode.com/problemset/all/' target='_blank' class='roadmap-link' style='background: #f39c12;'><i class='fas fa-code'></i> Practice Coding Here</a>";
                        } else {
                            echo "<b>Expert Level:</b> Exceptional! You've mastered the technical round. Shift your focus to communication skills and system design for high-package roles.";
                        }
                    ?>
                </p>
            </div>
        </div>

        <div class="motivation">
            <?php 
                $quotes = [
                    "Success is not final, failure is not fatal: it is the courage to continue that counts.",
                    "Your only limit is your mind. Keep pushing!",
                    "Great things never come from comfort zones.",
                    "Code is like humor. When you have to explain it, it’s bad. Keep practicing!"
                ];
                echo $quotes[array_rand($quotes)];
            ?>
        </div>

        <div class="btn-group">
            <a href="dashboard.php" class="btn btn-home"><i class="fas fa-home"></i> Return to Dashboard</a>
            
            <?php if($status == 'PASS'): ?>
                <a href="generate_resume.php" class="btn btn-resume"><i class="fas fa-file-pdf"></i> View Verified Resume</a>
            <?php endif; ?>
            
            <button onclick="window.print()" class="btn" style="background:#e2e8f0; color:#475569;"><i class="fas fa-print"></i> Print Result</button>
        </div>
    </div>

    <script>
        <?php if($status == 'PASS'): ?>
        confetti({
            particleCount: 150,
            spread: 70,
            origin: { y: 0.6 },
            colors: ['#1877f2', '#2ecc71', '#ffc107']
        });
        <?php endif; ?>
    </script>

</body>
</html>