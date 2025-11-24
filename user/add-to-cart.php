<?php
require __DIR__ . '/../includes/auth-check.php';
require __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['game_id'])) {
    $game_id = (int)$_POST['game_id'];
    $user_id = $_SESSION['user_id'];
    
    try {
        // Now try to insert/update cart
        $stmt = $conn->prepare("INSERT INTO Cart (user_id, game_id, quantity) VALUES (?, ?, 1) 
                              ON DUPLICATE KEY UPDATE quantity = quantity + 1");
        $stmt->bind_param("ii", $user_id, $game_id);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Game added to cart!";
        } else {
            $_SESSION['error_message'] = "Failed to add game to cart.";
        }
        
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
    }
    
    header("Location: cart.php");
    exit;
}

header("Location: ../index.php");
exit;
