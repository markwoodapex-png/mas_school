<?php
session_start();
require_once 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        try {
            // 1. Check the Users table first
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                // If user is Admin, allow dashboard
                if ($user['role'] === 'admin') {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['full_name'];
                    $_SESSION['user_role'] = 'admin';
                    header("Location: admin-dashboard.php");
                    exit();
                } else {
                    $error = "Authorized. However, the Teacher/Staff Portal is still in development. Access to Admin Dashboard is restricted.";
                }
            } else {
                // 2. If not in Users or not Admin, check Teachers table specifically
                $stmt = $pdo->prepare("SELECT * FROM teachers WHERE email = ?");
                $stmt->execute([$email]);
                $teacher = $stmt->fetch();

                if ($teacher && password_verify($password, $teacher['password'])) {
                    $error = "Institutional identity verified (Teacher). Access to Admin Dashboard is restricted.";
                } else {
                    $error = "Invalid institutional credentials.";
                }
            }
        } catch (PDOException $e) {
            $error = "Authentication system error. Please try again later.";
        }
    } else {
        $error = "Please provide both email and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | IBIS School</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="noise-overlay">

    <div class="login-surface">
        <!-- Floating Particles Effect -->
        <div class="hero-particles" id="login-particles"></div>

        <div class="login-card">
            <div class="login-header">
                <img src="images/logo.jpeg" alt="IBIS Logo" class="login-logo glow-hover">
                <h2 class="split-text animate">Welcome Back</h2>
                <p>Secure Portal Admission</p>
            </div>

            <div class="glass-card-dark login-form-container reveal active">
                <?php if ($error): ?>
                    <div style="background: rgba(255, 107, 107, 0.15); color: #ff6b6b; padding: 1rem; border-radius: 8px; margin-bottom: 2rem; font-size: 0.85rem; border: 1px solid rgba(255, 107, 107, 0.2); text-align: center;">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                <form class="portal-form" id="login-form" method="POST">
                    <div class="form-group">
                        <label
                            style="color: rgba(255,255,255,0.8); font-size: 0.7rem; letter-spacing: 1px;">INSTITUTIONAL
                            EMAIL</label>
                        <input type="email" name="email" placeholder="example@ibis.edu.pk" required>
                    </div>

                    <div class="form-group">
                        <label style="color: rgba(255,255,255,0.8); font-size: 0.7rem; letter-spacing: 1px;">SECURE
                            PASSWORD</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox">
                            <span>Keep me signed in</span>
                        </label>
                        <a href="#" class="forgot-link">Credentials Help?</a>
                    </div>

                    <button type="submit" class="btn-imperial btn-submit btn-magnetic"
                        style="margin-top: 2.5rem; width: 100%; border-radius: 4px;">
                        <span class="btn-text">Authorize Access</span>
                    </button>
                </form>
            </div>

            <div style="text-align: center;">
                <a href="index.php" class="back-home">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z" />
                    </svg>
                    <span>Return to Campus</span>
                </a>
            </div>
        </div>
    </div>

    <script src="main.js"></script>
    <script>
        // Specific particles for login page
        const loginParticles = document.getElementById('login-particles');
        if (loginParticles) {
            for (let i = 0; i < 20; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 10 + 's';
                particle.style.animationDuration = (Math.random() * 8 + 8) + 's';
                particle.style.background = 'var(--imperial-gold)';
                loginParticles.appendChild(particle);
            }
        }
    </script>
</body>

</html>