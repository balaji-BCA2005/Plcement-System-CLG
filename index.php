<?php
require 'includes/header_footer.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['student_id'])) {
    header("Location: dashboard.php");
    exit();
}

getHeader("COLLEGE PLACEMENT MANAGEMENT SYSTEM");
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');

    :root {
        --primary: #0B1120;
        --accent: #1877F2;
        --dark: #0b2046;
        --glass: rgba(255, 255, 255, 0.8);
    }

    body { 
        font-family: 'Outfit', sans-serif; 
        background: #fff; 
        overflow-x: hidden; 
        margin: 0;
    }

    .hero { 
        position: relative;
        display: flex; 
        align-items: center; 
        justify-content: space-between; 
        padding: 100px 8%; 
        background: radial-gradient(circle at top right, #eef5ff 0%, #ffffff 100%); 
        min-height: 85vh; 
        gap: 50px; 
    }

    .hero-content { flex: 1; z-index: 2; }
    
    .hero-content h1 { 
        font-size: 56px; 
        font-weight: 800; 
        color: var(--dark); 
        line-height: 1.1; 
        margin-bottom: 25px; 
        letter-spacing: -1px;
    }

    .hero-content h1 span { 
        background: linear-gradient(90deg, #1877f2, #00d2ff, #1877f2);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shine 3s linear infinite;
    }

    @keyframes shine { to { background-position: 200% center; } }

    .seminar-line { 
        font-size: 18px; 
        color: #5a7184; 
        line-height: 1.8; 
        margin-bottom: 40px; 
        border-left: 4px solid var(--accent); 
        padding-left: 20px; 
    }
    
    .hero-btns { display: flex; gap: 20px; }

    .btn { 
        padding: 16px 35px; 
        border-radius: 50px; 
        font-weight: 600; 
        text-decoration: none; 
        font-size: 16px; 
        transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        display: inline-flex; 
        align-items: center; 
        gap: 10px; 
    }

    .btn-primary { 
        background: var(--primary); 
        color: #fff; 
        box-shadow: 0 10px 25px rgba(24, 119, 242, 0.4); 
    }

    .btn-primary:hover { 
        transform: scale(1.05) translateY(-5px); 
        box-shadow: 0 15px 35px rgba(24, 119, 242, 0.5); 
    }
    
    .btn-outline { 
        background: #fff; 
        color: var(--dark); 
        border: 1px solid #e2e8f0; 
    }

    .btn-outline:hover { 
        background: var(--dark); 
        color: #fff; 
        transform: translateY(-3px); 
    }

    .hero-image { flex: 1; position: relative; z-index: 2; display: flex; justify-content: center; }

    .glass-card {
        background: var(--glass);
        backdrop-filter: blur(15px);
        padding: 30px; 
        border-radius: 30px;
        border: 1px solid rgba(255,255,255,0.5);
        box-shadow: 0 25px 50px rgba(0,0,0,0.1);
        transition: 0.5s;
    }

    .glass-card:hover { transform: perspective(1000px) rotateY(-10deg) rotateX(5deg); }

    .glass-card img { 
        width: 100%; 
        max-width: 400px; 
        border-radius: 15px; 
    }

    .floating-badge { 
        position: absolute; 
        top: -30px; 
        right: -20px; 
        background: #fff; 
        padding: 15px 25px; 
        border-radius: 20px; 
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        display: flex; 
        align-items: center; 
        gap: 12px; 
        border: 1px solid #f1f5f9;
    }

    .floating-badge i { font-size: 28px; color: #2ecc71; }

    .feature-cards { 
        display: grid; 
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); 
        gap: 30px; 
        padding: 80px 8%; 
        background: #fdfdff; 
    }

    .card { 
        background: #fff; 
        padding: 40px; 
        border-radius: 25px; 
        border: 1px solid #f1f5f9; 
        transition: 0.5s; 
    }

    .card:hover { 
        border-color: var(--accent); 
        transform: translateY(-10px); 
        box-shadow: 0 20px 40px rgba(24, 119, 242, 0.08); 
    }

    .card i { font-size: 35px; color: var(--accent); margin-bottom: 20px; display: block; }

    @media (max-width: 1024px) {
        .hero { 
            flex-direction: column; 
            text-align: center; 
            padding: 60px 5%; 
            gap: 40px; 
        }
        .hero-content h1 { font-size: 38px; }
        .hero-btns { 
            justify-content: center; 
            flex-direction: column; 
            align-items: center;
        }
        .btn { width: 100%; max-width: 300px; justify-content: center; }
        .seminar-line { border-left: none; border-top: 4px solid var(--accent); padding: 20px 0; }
        .hero-image { order: -1; }
        .glass-card img { max-width: 300px; }
    }

    @media (max-width: 480px) {
        .hero-content h1 { font-size: 30px; }
        .floating-badge { display: none; }
    }
</style>

<section class="hero">
    <div class="hero-content">
        <h1 data-aos="fade-up">DAYANAND COMMERCE <br><span>COLLEGE LATUR.</span></h1>
        <p class="seminar-line" data-aos="fade-up" data-aos-delay="100">
            A next-generation portal that intelligently maps your BCA/MCA skills 
            with real-time industry requirements using AI-driven assessments.
        </p>
        <div class="hero-btns" data-aos="fade-up" data-aos-delay="200">
            <a href="admin_login.php" class="btn btn-primary">
                <i class="fas fa-shield-alt"></i> Admin Gateway
            </a>
            <a href="login.php" class="btn btn-outline">
                <i class="fas fa-rocket"></i> Student Portal
            </a>
        </div>
    </div>
    
    <div class="hero-image" data-aos="zoom-in">
        <div class="glass-card">
            <img src="assets/images/img.png" alt="College Logo">
            <div class="floating-badge">
                <i class="fas fa-check-circle"></i>
                <div>
                    <h4 style="margin:0; font-size:16px;">AI Verified</h4>
                    <p style="margin:0; font-size:12px; color:#64748b;">Assessment Secure</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="feature-cards">
    <div class="card" data-aos="fade-up">
        <i class="fas fa-microchip"></i>
        <h3>AI-Skill Filtering</h3>
        <p>Our algorithm maps your technical stacks directly with 2026 hiring criteria.</p>
    </div>

    <div class="card" data-aos="fade-up" data-aos-delay="100">
        <i class="fas fa-bolt"></i>
        <h3>Live Proctored Quiz</h3>
        <p>High-intensity technical rounds with zero-latency timer and cheating detection.</p>
    </div>

    <div class="card" data-aos="fade-up" data-aos-delay="200">
        <i class="fas fa-map-marked-alt"></i>
        <h3>Growth Roadmap</h3>
        <p>Get automated resource links for topics where you scored low.</p>
    </div>
</section>

<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });
</script>

<?php
getFooter();
?>