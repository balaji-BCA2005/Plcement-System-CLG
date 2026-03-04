function startQuizTimer(durationInSeconds, displayElementId, formId) {
    let timer = durationInSeconds;
    const display = document.getElementById(displayElementId);
    const quizForm = document.getElementById(formId);

    if (!display || !quizForm) return;

    const interval = setInterval(() => {
        let minutes = Math.floor(timer / 60);
        let seconds = timer % 60;

        display.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;

        if (--timer < 0) {
            clearInterval(interval);
            alert("Time is up! Your quiz will be submitted automatically.");
            quizForm.submit(); 
        }
    }, 1000);
}

function setupAntiCheat(formId) {
    let warningCount = 0;
    const maxWarnings = 3;
    const quizForm = document.getElementById(formId);

    if (!quizForm) return;

    document.addEventListener("visibilitychange", function() {
        if (document.hidden) {
            warningCount++;
            
            if (warningCount >= maxWarnings) {
                alert("🚨 FINAL WARNING: You switched tabs 3 times. Your exam is auto-submitting!");
                quizForm.submit(); 
            } else {
                alert(`⚠️ WARNING (${warningCount}/${maxWarnings}): Do not switch tabs or minimize window! Your exam will be submitted automatically if you do this ${maxWarnings - warningCount} more time(s).`);
            }
        }
    });

    document.addEventListener("contextmenu", function(e) {
        e.preventDefault();
        alert("⚠️ Right-click is not allowed during the exam!");
    });
}

function validateSkills() {
    const skillInput = document.querySelector('input[name="technical_skills"]');
    if (skillInput) {
        skillInput.addEventListener('blur', function() {
            if (this.value && !this.value.includes(',')) {
                alert("Please enter skills separated by commas (e.g. PHP, Java, React)");
            }
        });
    }
}

function confirmLogout() {
    const logoutBtn = document.querySelector('.nav-btn[href="logout.php"]');
    
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if (!confirm("Are you sure you want to logout?")) {
                e.preventDefault();
            }
        });
    }
}

document.addEventListener("DOMContentLoaded", confirmLogout);