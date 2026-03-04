<?php
function getHeader($title = "Smart Placement 2026") {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $title; ?></title>
        <link rel="stylesheet" href="assets/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
        
        <style>
            .navbar {
                display: flex;
                justify-content: space-between;
                align-items: center;
                background: #0B1120;
                padding: 15px 8%;
                position: sticky;
                top: 0;
                z-index: 1000;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            }
            .logo {
                color: #fff;
                text-decoration: none;
                font-size: 20px;
                font-weight: 700;
                text-transform: uppercase;
            }
            .logo span { color: #1877F2; }
            
            .nav-links { display: flex; align-items: center; gap: 20px; }
            .nav-links a {
                color: #fff;
                text-decoration: none;
                font-weight: 500;
                transition: 0.3s;
            }
            .nav-btn {
                background: #1877F2;
                padding: 10px 20px;
                border-radius: 5px;
                color: #fff !important;
            }

            .menu-toggle { display: none; color: #fff; font-size: 24px; cursor: pointer; }
            
            @media (max-width: 992px) {
                .menu-toggle { display: block; }
                .nav-links {
                    position: fixed;
                    right: -100%;
                    top: 0;
                    height: 100vh;
                    width: 280px;
                    background: #0B1120;
                    flex-direction: column;
                    padding: 80px 30px;
                    transition: 0.4s ease;
                    box-shadow: -10px 0 20px rgba(0,0,0,0.2);
                }
                .nav-links.active { right: 0; }
                .nav-links a { font-size: 18px; width: 100%; }
                .close-btn { position: absolute; top: 20px; right: 20px; color: #fff; font-size: 25px; cursor: pointer; }
            }
            .close-btn { 
                display: none;
            }

            @media (max-width: 992px) {
                .close-btn { 
                    display: block;
                    position: absolute; 
                    top: 20px; 
                    right: 20px; 
                    color: #fff; 
                    font-size: 25px; 
                    cursor: pointer; 
                }
            }
        </style>
    </head>
    <body>
        <nav class="navbar">
           <a href="index.php" class="logo">COLLEGE PLACEMENT<span> MANAGEMENT SYSTEM</span></a>
            
            <div class="menu-toggle" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </div>

            <div class="nav-links" id="navLinks">
                <i class="fas fa-times close-btn" onclick="toggleMenu()"></i>
                <?php if(isset($_SESSION['student_id'])): ?>
                    <a href="dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
                    <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
                    <a href="logout.php" class="nav-btn">Logout</a>
                <?php else: ?>
                    <a href="index.php">Home</a>
                    <a href="login.php">Login</a>
                    <a href="history.php"><i class="fas fa-history"></i> History</a>
                    <a href="register.php" class="nav-btn">Register Now</a>
                <?php endif; ?>
            </div>
        </nav>

        <script>
            function toggleMenu() {
                document.getElementById("navLinks").classList.toggle("active");
            }
        </script>
    <?php
}

function getFooter() {
    ?>
        <footer style="background: #0b2046; color: white; text-align: center; padding: 25px; margin-top: 50px; font-size: 14px;">
            <p>&copy; 2026 SRTMUN UNIVERSITY | BCA FINAL YEAR PROJECT</p>
        </footer>
    </body>
    </html>
    <?php
}
?>