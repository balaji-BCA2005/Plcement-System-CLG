<?php
session_start();
require 'config/db.php';

$step = 1;
$error = '';
$success = '';

if (isset($_POST['check_user'])) {
    $login_input = trim($_POST['login_input']);
    $role = $_POST['role']; 
    
    if ($role == 'admin') {
        $table = 'admins';
        $column = 'username';
    } else {
        $table = 'students';
        $column = 'email';
    }

    $stmt = $conn->prepare("SELECT id, sec_ans1, sec_ans2, sec_ans3 FROM $table WHERE $column = ?");
    $stmt->bind_param("s", $login_input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['reset_id'] = $login_input;
        $_SESSION['reset_role'] = $role;
        $_SESSION['reset_table'] = $table;
        $_SESSION['reset_column'] = $column;
        $_SESSION['db_answers'] = [$user['sec_ans1'], $user['sec_ans2'], $user['sec_ans3']];
        $step = 2;
    } else {
        $error = "Account not found in selected role!";
    }
}

if (isset($_POST['verify_answers'])) {
    $ans1 = strtolower(trim($_POST['ans1']));
    $ans2 = strtolower(trim($_POST['ans2']));
    $ans3 = strtolower(trim($_POST['ans3']));
    $db_answers = $_SESSION['db_answers'];

    if ($ans1 == strtolower($db_answers[0]) && $ans2 == strtolower($db_answers[1]) && $ans3 == strtolower($db_answers[2])) {
        $step = 3;
    } else {
        $error = "Security answers are incorrect!";
        $step = 2;
    }
}

if (isset($_POST['update_password'])) {
    $role = $_SESSION['reset_role'];
    
    if ($role == 'admin') {
        $new_password = $_POST['new_password']; 
    } else {
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT); 
    }

    $table = $_SESSION['reset_table'];
    $column = $_SESSION['reset_column'];
    $login_id = $_SESSION['reset_id'];

    $update_stmt = $conn->prepare("UPDATE $table SET password = ? WHERE $column = ?");
    $update_stmt->bind_param("ss", $new_password, $login_id);
    
    if ($update_stmt->execute()) {
        $success = "Password reset successfully! You can login now.";
        session_unset();
    } else {
        $error = "Failed to update password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | SmartPlacement</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        
        body {
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
            background: #0b1120; position: relative; overflow: hidden; color: #fff;
        }

        .blob-1, .blob-2 { position: absolute; border-radius: 50%; filter: blur(80px); z-index: 1; }
        .blob-1 {
            width: 400px; height: 400px; background: #1877f2;
            top: -100px; left: -100px; opacity: 0.3;
            animation: float 6s ease-in-out infinite alternate;
        }
        .blob-2 {
            width: 350px; height: 350px; background: #00d2ff;
            bottom: -50px; right: -50px; opacity: 0.2;
            animation: float 8s ease-in-out infinite alternate-reverse;
        }

        @keyframes float {
            0% { transform: translate(0, 0); }
            100% { transform: translate(40px, 40px); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 45px 40px; border-radius: 24px;
            width: 100%; max-width: 420px; z-index: 2;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }

        .login-header { text-align: center; margin-bottom: 30px; }
        .login-header h2 { font-size: 28px; font-weight: 800; margin-bottom: 5px; color: #fff; }
        .login-header h2 i { color: #1877f2; }
        .login-header p { color: #94a3b8; font-size: 14px; }

        .alert { padding: 12px; border-radius: 10px; font-size: 14px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .alert-success { background: rgba(46, 204, 113, 0.1); border: 1px solid rgba(46, 204, 113, 0.5); color: #2ecc71; }
        .alert-danger { background: rgba(231, 76, 60, 0.1); border: 1px solid rgba(231, 76, 60, 0.5); color: #ff6b6b; }

        .input-group { margin-bottom: 20px; position: relative; }
        .input-group label { display: block; font-size: 13px; font-weight: 700; color: #cbd5e1; margin-bottom: 8px; }
        .input-box { position: relative; }
        .input-box .icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 16px; z-index: 2; }
        
        .input-box input, .input-box select {
            width: 100%; padding: 14px 15px 14px 45px;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px; font-size: 15px; color: #fff;
            transition: 0.3s all; outline: none; appearance: none;
            position: relative; z-index: 1;
        }
        .input-box select option { background: #0b1120; color: #fff; }
        .input-box input::placeholder { color: #64748b; }
        .input-box input:focus, .input-box select:focus {
            border-color: #1877f2; background: rgba(0, 0, 0, 0.4);
            box-shadow: 0 0 15px rgba(24, 119, 242, 0.3);
        }

        .step-info { color: #94a3b8; font-size: 14px; text-align: center; margin-bottom: 25px; font-weight: 600; }

        .btn-login {
            width: 100%; padding: 15px;
            background: linear-gradient(135deg, #1877f2, #00d2ff);
            border: none; border-radius: 10px; color: #fff; font-size: 16px;
            font-weight: 700; cursor: pointer; transition: 0.3s;
            display: flex; justify-content: center; align-items: center; gap: 10px;
            box-shadow: 0 10px 20px rgba(24, 119, 242, 0.3); text-transform: uppercase; letter-spacing: 1px;
        }
        .btn-login:hover { transform: translateY(-3px); box-shadow: 0 15px 30px rgba(24, 119, 242, 0.5); }

        .register-link { text-align: center; margin-top: 25px; font-size: 14px; color: #94a3b8; }
        .register-link a { color: #00d2ff; text-decoration: none; font-weight: 700; }
        .register-link a:hover { text-decoration: underline; color: #fff; }
    </style>
</head>
<body>

    <div class="blob-1"></div>
    <div class="blob-2"></div>

    <div class="login-card">
        
        <div class="login-header">
            <h2><i class="fas fa-unlock-alt"></i> Reset Password</h2>
            <p>Recover your SmartPlacement account securely.</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if($success): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <a href="login.php" class="btn-login" style="text-decoration:none; margin-top:15px;">
                Go to Login <i class="fas fa-arrow-right"></i>
            </a>
        <?php endif; ?>

        <?php if ($step == 1 && !$success): ?>
            <div class="step-info">Step 1: Identify your account</div>
            <form method="POST">
                <div class="input-group">
                    <label>Select Role</label>
                    <div class="input-box">
                        <i class="fas fa-user-shield icon"></i>
                        <select name="role" required>
                            <option value="student">Student</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                </div>
                
                <div class="input-group">
                    <label>Email or Admin Username</label>
                    <div class="input-box">
                        <i class="fas fa-user icon"></i>
                        <input type="text" name="login_input" placeholder="Enter Email / Username" required>
                    </div>
                </div>
                
                <button type="submit" name="check_user" class="btn-login">Next Step <i class="fas fa-arrow-right"></i></button>
            </form>
        <?php endif; ?>

        <?php if ($step == 2): ?>
            <div class="step-info" style="color: #00d2ff;">Step 2: Security Verification</div>
            <form method="POST">
                <div class="input-group">
                    <label>Q1: What is your favorite color?</label>
                    <div class="input-box">
                        <i class="fas fa-palette icon"></i>
                        <input type="text" name="ans1" placeholder="Your Answer" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Q2: What is your pet's name?</label>
                    <div class="input-box">
                        <i class="fas fa-paw icon"></i>
                        <input type="text" name="ans2" placeholder="Your Answer" required>
                    </div>
                </div>

                <div class="input-group">
                    <label>Q3: Which city were you born in?</label>
                    <div class="input-box">
                        <i class="fas fa-city icon"></i>
                        <input type="text" name="ans3" placeholder="Your Answer" required>
                    </div>
                </div>

                <button type="submit" name="verify_answers" class="btn-login"><i class="fas fa-shield-check"></i> Verify Answers</button>
            </form>
        <?php endif; ?>

        <?php if ($step == 3): ?>
            <div class="step-info" style="color: #2ecc71;">Step 3: Identity verified!</div>
            <form method="POST">
                <div class="input-group">
                    <label>Enter New Password</label>
                    <div class="input-box">
                        <i class="fas fa-key icon"></i>
                        <input type="password" name="new_password" placeholder="Enter Secure Password" required>
                    </div>
                </div>
                <button type="submit" name="update_password" class="btn-login"><i class="fas fa-save"></i> Update Password</button>
            </form>
        <?php endif; ?>

        <?php if (!$success): ?>
            <div class="register-link" style="margin-top: 25px;">
                Remembered your password? <a href="login.php">Back to Login</a>
            </div>
        <?php endif; ?>

    </div>

</body>
</html>