<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id']) || !isset($_POST['book_id']) || !isset($_POST['page'])) {
    echo "Error: Missing data";
    exit;
}

$user_id = $_SESSION['user_id'];
$book_id = (int)$_POST['book_id'];
$page = (int)$_POST['page'];

// Insert or Update (Upsert)
$sql = "INSERT INTO reading_progress (user_id, book_id, current_page) 
        VALUES ($user_id, $book_id, $page) 
        ON DUPLICATE KEY UPDATE current_page = $page, last_accessed = NOW()";

if ($conn->query($sql)) {
    echo "Success";
} else {
    echo "Error: " . $conn->error;
}
?>