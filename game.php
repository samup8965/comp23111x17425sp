<?php
session_start();
header('Content-Type: application/json'); // Ensure JSON response type

// Initialize or reset the game if no target number is set
if (!isset($_SESSION['target'])) {
    $_SESSION['target'] = rand(1, 100); // Random target number
    $_SESSION['guess_count'] = 0;       // Guess count for the current game
    $_SESSION['history'] = [];          // Store guess history
}

$guess = isset($_POST['guess']) ? intval($_POST['guess']) : null;
$response = '';

// Handle the guess logic
if ($guess !== null && $guess >= 1 && $guess <= 100) {
    $_SESSION['guess_count']++;
    $_SESSION['history'][] = $guess;

    if ($guess < $_SESSION['target']) {
        $response = "Too low! Try again.";
    } elseif ($guess > $_SESSION['target']) {
        $response = "Too high! Try again.";
    } else {
        $response = "Congratulations! You've guessed the number {$_SESSION['target']} in {$_SESSION['guess_count']} attempts.";
        saveScore($_SESSION['guess_count']); // Save score in leaderboard

        // Clear session data after the correct guess
        session_unset();
        session_destroy();
    }
} else {
    $response = "Please enter a valid number between 1 and 100.";
}

// Send the response back to JavaScript (AJAX)
echo json_encode([
    "message" => $response,
    "history" => $_SESSION['history'],
    "leaderboard" => loadLeaderboard(),
]);

// Save the score in leaderboard (leaderboard.json file)
function saveScore($score) {
    $file = 'leaderboard.json';
    $leaderboard = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $leaderboard[] = $score;
    sort($leaderboard); // Sort scores for best performance
    file_put_contents($file, json_encode(array_slice($leaderboard, 0, 5))); // Keep top 5 scores
}

// Load the leaderboard from leaderboard.json
function loadLeaderboard() {
    $file = 'leaderboard.json';
    return file_exists($file) ? json_decode(file_get_contents($file), true) : [];
}
?>
