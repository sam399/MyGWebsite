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
$default_redirect = '/MyGWebsite/search.php';
$redirect_url = $_SERVER['HTTP_REFERER'] ?? $default_redirect;

// Validate that the referer is from our site to prevent open redirects
$parsed_url = parse_url($redirect_url);
$parsed_current = parse_url('http://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']);

// If host is present, it must match our host
if (isset($parsed_url['host']) && $parsed_url['host'] !== $parsed_current['host']) {
    $redirect_url = $default_redirect;
}

header("Location: " . $redirect_url);
exit;
