<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    die("Please login first");
}

$conn = getDB();
$user_id = $_SESSION['user_id'];

echo "<h1>Wallet Test</h1>";
echo "<p>Logged in as: " . htmlspecialchars($_SESSION['name']) . "</p>";
echo "<p>User ID: " . $user_id . "</p>";

$wallet_query = "SELECT wallet_balance FROM users WHERE id = $user_id";
$result = $conn->query($wallet_query);

if ($result) {
    $data = $result->fetch_assoc();
    if ($data) {
        echo "<h2>✅ Wallet Balance: ₱" . number_format($data['wallet_balance'], 2) . "</h2>";
    } else {
        echo "<h2>❌ No user found with ID: $user_id</h2>";
    }
} else {
    echo "<h2>❌ Query Error: " . $conn->error . "</h2>";
}

echo "<hr>";
echo "<a href='browse.php'>Go to Browse Page</a>";

$conn->close();
?>