<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $gender = $_POST['gender'] ?? '';
    $division = $_POST['division'] ?? '';
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    $errors = [];
    
    if (empty($first_name)) {
        $errors[] = "First name is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $first_name)) {
        $errors[] = "First name can only contain letters and spaces";
    }
    
    if (empty($last_name)) {
        $errors[] = "Last name is required";
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $last_name)) {
        $errors[] = "Last name can only contain letters and spaces";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format";
    } else {
        $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();
        if ($check_email->num_rows > 0) {
            $errors[] = "Email already registered";
        }
        $check_email->close();
    }
    
    if (empty($phone)) {
        $errors[] = "Phone number is required";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must be 10 digits";
    }
    
    if (empty($gender)) {
        $errors[] = "Please select gender";
    }
    
    if (empty($division)) {
        $errors[] = "Please select division";
    }
    
    if (empty($password)) {
        $errors[] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    if ($password != $confirm_password) {
        $errors[] = "Passwords do not match";
    }
    
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, phone, gender, division, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $first_name, $last_name, $email, $phone, $gender, $division, $hashed_password);
        
        if ($stmt->execute()) {
            $success = "🎉 Registration successful! You can now login.";
            $_POST = array();
        } else {
            $error = "❌ Registration failed. Please try again.";
        }
        $stmt->close();
    } else {
        $error = "⚠️ " . implode("<br>⚠️ ", $errors);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Create Account</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h2 class="form-title">Create Account</h2>
            
            <?php if($error): ?>
                <div class="alert alert-error">
                    <span style="font-size: 1.2rem;">⚠️</span>
                    <div><?php echo $error; ?></div>
                </div>
            <?php endif; ?>
            
            <?php if($success): ?>
                <div class="alert alert-success">
                    <span style="font-size: 1.2rem;">✅</span>
                    <div><?php echo $success; ?></div>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" id="registerForm">
                <div class="form-group floating-label">
                    <input type="text" class="form-control" id="first_name" name="first_name" 
                           placeholder=" " value="<?php echo isset($_POST['first_name']) ? htmlspecialchars($_POST['first_name']) : ''; ?>" 
                           required pattern="[A-Za-z ]+" title="Only letters and spaces allowed">
                    <label for="first_name">First Name *</label>
                </div>
                
                <div class="form-group floating-label">
                    <input type="text" class="form-control" id="last_name" name="last_name" 
                           placeholder=" " value="<?php echo isset($_POST['last_name']) ? htmlspecialchars($_POST['last_name']) : ''; ?>" 
                           required pattern="[A-Za-z ]+" title="Only letters and spaces allowed">
                    <label for="last_name">Last Name *</label>
                </div>
                
                <div class="form-group floating-label">
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder=" " value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                           required>
                    <label for="email">Email Address *</label>
                </div>
                
                <div class="form-group floating-label">
                    <input type="tel" class="form-control" id="phone" name="phone" 
                           placeholder=" " value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" 
                           pattern="[0-9]{10}" maxlength="10" required>
                    <label for="phone">Phone Number *</label>
                </div>
                
                <div class="form-group">
                    <label>Gender *</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="gender" value="male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'male') ? 'checked' : ''; ?> required>
                            <span>👨 Male</span>
                        </label>
                        <label>
                            <input type="radio" name="gender" value="female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'female') ? 'checked' : ''; ?>>
                            <span>👩 Female</span>
                        </label>
                        <label>
                            <input type="radio" name="gender" value="other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'other') ? 'checked' : ''; ?>>
                            <span>🧑 Other</span>
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="division">Division *</label>
                    <select class="form-control" id="division" name="division" required>
                        <option value="" disabled selected>🏢 Select your division</option>
                        <option value="Dhaka" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Dhaka') ? 'selected' : ''; ?>>📍 Dhaka</option>
                        <option value="Chittagong" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Chittagong') ? 'selected' : ''; ?>>📍 Chittagong</option>
                        <option value="Rajshahi" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Rajshahi') ? 'selected' : ''; ?>>📍 Rajshahi</option>
                        <option value="Khulna" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Khulna') ? 'selected' : ''; ?>>📍 Khulna</option>
                        <option value="Barisal" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Barisal') ? 'selected' : ''; ?>>📍 Barisal</option>
                        <option value="Sylhet" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Sylhet') ? 'selected' : ''; ?>>📍 Sylhet</option>
                        <option value="Rangpur" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Rangpur') ? 'selected' : ''; ?>>📍 Rangpur</option>
                        <option value="Mymensingh" <?php echo (isset($_POST['division']) && $_POST['division'] == 'Mymensingh') ? 'selected' : ''; ?>>📍 Mymensingh</option>
                    </select>
                </div>
                
                <div class="form-group floating-label">
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder=" " minlength="6" required>
                    <label for="password">Password *</label>
                    <div class="password-strength">
                        <div class="password-strength-bar" id="passwordStrength"></div>
                    </div>
                </div>
                
                <div class="form-group floating-label">
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" 
                           placeholder=" " minlength="6" required>
                    <label for="confirm_password">Confirm Password *</label>
                    <span id="passwordMatch" style="font-size: 0.85rem; margin-top: 0.3rem; display: block;"></span>
                </div>
                
                <button type="submit" class="btn" id="submitBtn">
                    <span>Create Account</span>
                    <span class="loading" style="display: none;"></span>
                </button>
                
                <div class="text-center mt-3">
                    Already have an account? <a href="login.php" class="link">Sign in here</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        var password = this.value;
        var strengthBar = document.getElementById('passwordStrength');
        
        if (password.length === 0) {
            strengthBar.className = 'password-strength-bar';
        } else if (password.length < 6) {
            strengthBar.className = 'password-strength-bar strength-weak';
        } else if (password.length < 10) {
            strengthBar.className = 'password-strength-bar strength-medium';
        } else {
            strengthBar.className = 'password-strength-bar strength-strong';
        }
    });
    
    // Password match validation
    document.getElementById('confirm_password').addEventListener('input', function() {
        var password = document.getElementById('password').value;
        var confirm = this.value;
        var matchSpan = document.getElementById('passwordMatch');
        
        if (password === confirm) {
            matchSpan.innerHTML = '✅ Passwords match';
            matchSpan.style.color = '#10b981';
        } else {
            matchSpan.innerHTML = '❌ Passwords do not match';
            matchSpan.style.color = '#ef4444';
        }
    });
    
    // Form submission with loading animation
    document.getElementById('registerForm').addEventListener('submit', function(e) {
        var password = document.getElementById('password').value;
        var confirm = document.getElementById('confirm_password').value;
        
        if (password !== confirm) {
            e.preventDefault();
            alert('⚠️ Passwords do not match!');
            return;
        }
        
        var submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.querySelector('span:first-child').style.display = 'none';
        submitBtn.querySelector('.loading').style.display = 'inline-block';
    });
    </script>
</body>
</html>