<?php
include('../include/conn.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header('Location: ../index.php');
    exit();
}

if (isset($_GET['id'])) {
    $requestId = $_GET['id'];
    
    $sql = "UPDATE book_requests SET approved = 1 WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $requestId);

    if ($stmt->execute()) {
        header("Location: book-requests.php?msg=approved");
    } else {
        header("Location: book-requests.php?msg=error");
    }
}
?>
