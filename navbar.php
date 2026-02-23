<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
    <div class="nav-brand">✨ UserSystem ✨</div>
    <ul class="nav-menu">
        <!-- Home is always visible for everyone -->
        <li><a href="index.php" class="<?php echo $current_page == 'index.php' ? 'active' : ''; ?>">🏠 Home</a></li>
        
        <?php if(isset($_SESSION['user_id'])): ?>
            <!-- Show these when logged in -->
            <li><a href="profile.php" class="<?php echo $current_page == 'profile.php' ? 'active' : ''; ?>">👤 Profile</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        <?php else: ?>
            <!-- Show these when logged out -->
            <li><a href="login.php" class="<?php echo $current_page == 'login.php' ? 'active' : ''; ?>">🔐 Login</a></li>
            <li><a href="register.php" class="<?php echo $current_page == 'register.php' ? 'active' : ''; ?>">📝 Register</a></li>
        <?php endif; ?>
    </ul>
</nav>