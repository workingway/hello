<?php
require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "⚠️ Please fill in all fields";
    } else {
        $stmt = $conn->prepare("SELECT id, first_name, last_name, email, phone, gender, division, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_phone'] = $user['phone'];
                $_SESSION['user_gender'] = $user['gender'];
                $_SESSION['user_division'] = $user['division'];
                
                header("Location: profile.php");
                exit();
            } else {
                $error = "❌ Invalid email or password";
            }
        } else {
            $error = "❌ Invalid email or password";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Welcome Back</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Welcome Back! 👋</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <span style="font-size: 1.2rem;">⚠️</span>
                    <div><?php echo $error; ?></div>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="loginForm">
                <div class="form-group floating-label">
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder=" " value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                    <label for="email">Email Address</label>
                </div>
                
                <div class="form-group floating-label">
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder=" " required>
                    <label for="password">Password</label>
                </div>
                
                <button type="submit" class="btn" id="submitBtn">
                    <span>Login</span>
                    <span class="loading" style="display: none;"></span>
                </button>
                
                <div class="text-center mt-3">
                    Don't have an account? <a href="register.php" class="link">Create one here</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    document.getElementById('loginForm').addEventListener('submit', function(e) {
        var submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.querySelector('span:first-child').style.display = 'none';
        submitBtn.querySelector('.loading').style.display = 'inline-block';
    });
    </script>
</body>
</html>