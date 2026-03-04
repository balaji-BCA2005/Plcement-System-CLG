<?php
session_start();
require 'config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $del_id = (int)$_GET['delete'];
    $conn->query("DELETE FROM questions WHERE id = $del_id");
    header("Location: manage_questions.php?msg=deleted");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_question'])) {
    $q_text = $conn->real_escape_string($_POST['question_text']);
    $opt_a = $conn->real_escape_string($_POST['option_a']);
    $opt_b = $conn->real_escape_string($_POST['option_b']);
    $opt_c = $conn->real_escape_string($_POST['option_c']);
    $opt_d = $conn->real_escape_string($_POST['option_d']);
    $correct = $conn->real_escape_string($_POST['correct_option']);
    $category = $conn->real_escape_string($_POST['category']); 
    $skill_tag = strtoupper($conn->real_escape_string($_POST['skill_tag'])); 

    $insert_sql = "INSERT INTO questions (question_text, option_a, option_b, option_c, option_d, correct_option, category, skill_tag) 
                   VALUES ('$q_text', '$opt_a', '$opt_b', '$opt_c', '$opt_d', '$correct', '$category', '$skill_tag')";
                   
    if ($conn->query($insert_sql)) {
        header("Location: manage_questions.php?msg=added");
        exit();
    } else {
        $error = "Error adding question: " . $conn->error;
    }
}

$questions = $conn->query("SELECT * FROM questions ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Question Bank - Admin</title>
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
        
        .grid-layout { display: grid; grid-template-columns: 1fr 2fr; gap: 30px; }
        @media (max-width: 1000px) { .grid-layout { grid-template-columns: 1fr; } }
        
        .form-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); align-self: start; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-weight: 600; font-size: 13px; color: #555; margin-bottom: 5px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-family: 'Poppins'; box-sizing: border-box; outline: none; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: #1877f2; }
        
        .options-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        
        .btn-primary { background: #1877f2; color: white; padding: 12px; width: 100%; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .btn-primary:hover { background: #0b5ed7; }
        
        .table-card { background: #fff; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-x: auto; height: fit-content; max-height: 800px; overflow-y: auto; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8fafc; color: #475569; padding: 15px; text-align: left; font-size: 13px; text-transform: uppercase; position: sticky; top: 0; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; font-size: 13px; }
        
        .badge-cat { background: #e0e7ff; color: #4338ca; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; display: inline-block; }
        .badge-skill { background: #dcfce7; color: #166534; padding: 4px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; display: inline-block; margin-top: 5px; }
        .correct-ans { color: #28a745; font-weight: 800; }
        .btn-delete { background: #fee2e2; color: #ef4444; padding: 6px 10px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 12px; transition: 0.3s; }
        .btn-delete:hover { background: #ef4444; color: #fff; }
        .alert-success { background: #dcfce7; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 600; border: 1px solid #bbf7d0; }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-user-shield"></i> Admin Panel</div>
        <a href="admin_dashboard.php" class="nav-link"><i class="fas fa-home"></i> Dashboard</a>
        <a href="manage_students.php" class="nav-link"><i class="fas fa-users"></i> Manage Students</a>
        <a href="manage_companies.php" class="nav-link"><i class="fas fa-building"></i> Manage Companies</a>
        <a href="manage_questions.php" class="nav-link active"><i class="fas fa-file-alt"></i> Question Bank</a>
        <a href="admin_logout.php" class="nav-link" style="margin-top: auto;"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        
        <div class="top-header">
            <h2 style="margin: 0; color: #0b2046;"><i class="fas fa-database"></i> Master Question Bank</h2>
            <p style="margin: 5px 0 0 0; color: #666; font-size: 14px;">Add MCQs with skill tags to train the AI Recommendation Engine.</p>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <?php if($_GET['msg'] == 'added'): ?>
                <div class="alert-success"><i class="fas fa-check-circle"></i> New question successfully added to the database!</div>
            <?php elseif($_GET['msg'] == 'deleted'): ?>
                <div class="alert-success" style="background: #fee2e2; color: #b91c1c; border-color: #fecaca;"><i class="fas fa-trash"></i> Question removed from the bank.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="grid-layout">
            
            <div class="form-card">
                <h3 style="margin-top:0; color:#0b2046;"><i class="fas fa-plus-circle"></i> Add New MCQ</h3>
                <form method="POST" action="">
                    
                    <div class="form-group">
                        <label>Question Type / Category</label>
                        <select name="category" required>
                            <option value="Technical">Technical</option>
                            <option value="Aptitude">Aptitude</option>
                            <option value="Logical Reasoning">Logical Reasoning</option>
                            <option value="English">Verbal / English</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Skill Tag (Important for Roadmap)</label>
                        <input type="text" name="skill_tag" placeholder="e.g. JAVA, PYTHON, MATHS" required>
                    </div>

                    <div class="form-group">
                        <label>Question Text</label>
                        <textarea name="question_text" rows="3" placeholder="Type the question here..." required></textarea>
                    </div>

                    <div class="options-grid">
                        <div class="form-group">
                            <label>Option A</label>
                            <input type="text" name="option_a" required>
                        </div>
                        <div class="form-group">
                            <label>Option B</label>
                            <input type="text" name="option_b" required>
                        </div>
                        <div class="form-group">
                            <label>Option C</label>
                            <input type="text" name="option_c" required>
                        </div>
                        <div class="form-group">
                            <label>Option D</label>
                            <input type="text" name="option_d" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Correct Answer</label>
                        <select name="correct_option" required>
                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>
                        </select>
                    </div>

                    <button type="submit" name="add_question" class="btn-primary"><i class="fas fa-save"></i> Save Question</button>
                </form>
            </div>

            <div class="table-card">
                <h3 style="margin-top:0; color:#0b2046;"><i class="fas fa-list"></i> Saved Questions</h3>
                <?php if($questions && $questions->num_rows > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Tags</th>
                                <th>Question & Options</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $questions->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <span class="badge-cat"><?php echo htmlspecialchars($row['category']); ?></span><br>
                                        <span class="badge-skill"><i class="fas fa-tag"></i> <?php echo htmlspecialchars($row['skill_tag']); ?></span>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: #333; margin-bottom: 8px;"><?php echo htmlspecialchars($row['question_text']); ?></div>
                                        <div style="color: #666;">
                                            A) <?php echo htmlspecialchars($row['option_a']); ?> | 
                                            B) <?php echo htmlspecialchars($row['option_b']); ?><br>
                                            C) <?php echo htmlspecialchars($row['option_c']); ?> | 
                                            D) <?php echo htmlspecialchars($row['option_d']); ?>
                                        </div>
                                        <div style="margin-top: 5px; font-size: 12px;">
                                            Correct Answer: <span class="correct-ans">Option <?php echo htmlspecialchars($row['correct_option']); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="manage_questions.php?delete=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this question?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <div style="text-align: center; padding: 30px;">
                        <i class="fas fa-file-invoice" style="font-size: 40px; color: #ccc; margin-bottom: 10px;"></i>
                        <p style="color: #888; margin: 0;">No questions added yet. Start building your bank!</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>

</body>
</html>