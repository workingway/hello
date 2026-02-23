<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get updated user data
$stmt = $conn->prepare("SELECT first_name, last_name, email, phone, gender, division, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Get gender emoji
function getGenderEmoji($gender) {
    switch($gender) {
        case 'male': return '👨';
        case 'female': return '👩';
        default: return '🧑';
    }
}

// Get division emoji
function getDivisionEmoji($division) {
    $emojis = [
        'Dhaka' => '🏛️',
        'Chittagong' => '⛰️',
        'Rajshahi' => '🏺',
        'Khulna' => '🌳',
        'Barisal' => '🌊',
        'Sylhet' => '🍃',
        'Rangpur' => '🌾',
        'Mymensingh' => '🎋'
    ];
    return $emojis[$division] ?? '📍';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - <?php echo htmlspecialchars($user['first_name']); ?></title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <div class="container">
        <div class="profile-card">
            <div class="profile-header">
                <h2>My Profile</h2>
            </div>
            
            <div class="profile-info" data-tooltip="Your first name">
                <strong>First Name</strong>
                <span><?php echo htmlspecialchars($user['first_name']); ?></span>
            </div>
            
            <div class="profile-info" data-tooltip="Your last name">
                <strong>Last Name</strong>
                <span><?php echo htmlspecialchars($user['last_name']); ?></span>
            </div>
            
            <div class="profile-info" data-tooltip="Your email address">
                <strong>Email</strong>
                <span>📧 <?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            
            <div class="profile-info" data-tooltip="Your phone number">
                <strong>Phone</strong>
                <span>📞 <?php echo htmlspecialchars($user['phone']); ?></span>
            </div>
            
            <div class="profile-info" data-tooltip="Your gender">
                <strong>Gender</strong>
                <span><?php echo getGenderEmoji($user['gender']) . ' ' . ucfirst(htmlspecialchars($user['gender'])); ?></span>
            </div>
            
            <div class="profile-info" data-tooltip="Your division">
                <strong>Division</strong>
                <span><?php echo getDivisionEmoji($user['division']) . ' ' . htmlspecialchars($user['division']); ?></span>
            </div>
            
            <div class="profile-info" data-tooltip="Account created on">
                <strong>Member Since</strong>
                <span>📅 <?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
            </div>
            
            <div class="text-center" style="margin-top: 2.5rem;">
                <a href="logout.php" class="btn" style="width: auto; padding: 0.8rem 2.5rem; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                    🚪 Logout
                </a>
            </div>
        </div>
    </div>
</body>
</html>