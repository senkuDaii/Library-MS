<?php
include('../include/conn.php');

if (isset($_GET['book_id'])) {
    $book_id = $_GET['book_id'];
    $query = "SELECT * FROM books WHERE BookId='$book_id'";
    $result = mysqli_query($conn, $query);

    if ($result) {
        echo json_encode(mysqli_fetch_assoc($result));
    } else {
        echo json_encode(['error' => 'Book not found']);
    }
}
?>
