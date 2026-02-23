<?php
require_once 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - User System</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="welcome-card">
            <h1>✨ Welcome to User System ✨</h1>
            <p>A complete user management system with modern design, secure authentication, and beautiful UI.</p>
            
            <?php if(isset($_SESSION['user_id'])): ?>
                <div style="background: #f0f9ff; padding: 2rem; border-radius: 20px; margin-top: 2rem;">
                    <h2 style="color: #0369a1; margin-bottom: 1rem;">Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h2>
                    <p style="font-size: 1.2rem; margin-bottom: 1.5rem;">We're glad to see you again.</p>
                    <a href="profile.php" class="btn" style="width: auto; padding: 1rem 3rem;">View My Profile</a>
                </div>
            <?php else: ?>
                <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 2.5rem;">
                    <a href="login.php" class="btn" style="width: auto; padding: 1rem 3rem;">🔐 Login</a>
                    <a href="register.php" class="btn" style="width: auto; padding: 1rem 3rem; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">📝 Register</a>
                </div>
            <?php endif; ?>
            
            <div style="margin-top: 3rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem;">
                <div style="padding: 1.5rem; background: #f8fafc; border-radius: 15px;">
                    <span style="font-size: 2rem;">🔒</span>
                    <h3 style="margin: 1rem 0 0.5rem;">Secure Login</h3>
                    <p style="color: #64748b;">Password hashing and session management for your security</p>
                </div>
                <div style="padding: 1.5rem; background: #f8fafc; border-radius: 15px;">
                    <span style="font-size: 2rem;">📱</span>
                    <h3 style="margin: 1rem 0 0.5rem;">Responsive Design</h3>
                    <p style="color: #64748b;">Looks great on all devices - desktop, tablet, and mobile</p>
                </div>
                <div style="padding: 1.5rem; background: #f8fafc; border-radius: 15px;">
                    <span style="font-size: 2rem;">✅</span>
                    <h3 style="margin: 1rem 0 0.5rem;">Full Validation</h3>
                    <p style="color: #64748b;">Complete client and server-side validation for all forms</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>