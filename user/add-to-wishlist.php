<?php
require __DIR__ . '/../includes/auth-check.php';
require __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['game_id'])) {
    $game_id = (int)$_POST['game_id'];
    $user_id = $_SESSION['user_id'];
    
    $stmt = $conn->prepare("INSERT IGNORE INTO Wishlist (user_id, game_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $game_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Game added to wishlist!";
        header("Location: wishlist.php");
        exit;
    } else {
        $_SESSION['error_message'] = "Failed to add game to wishlist.";
    }
}

// Redirect back to referring page or search if not set
$redirect_url = $_SERVER['HTTP_REFERER'] ?? '/MyGWebsite/search.php';
// Validate that the referer is from our site to prevent open redirects (basic check)
if (strpos($redirect_url, '/MyGWebsite/') === false) {
    $redirect_url = '/MyGWebsite/search.php';
}

header("Location: " . $redirect_url);
exit;
