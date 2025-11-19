<?php
include('../include/conn.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = $_POST['book_id'];
    $title = $_POST['title'];
    $author_id = $_POST['author_id'];
    $isbn = $_POST['isbn'];
    $publication_year = $_POST['publication_year'];
    $copies_available = $_POST['copies_available'];

    $query = "UPDATE books SET Title='$title', AuthorId='$author_id', ISBN='$isbn', PublicationYear='$publication_year', CopiesAvailable='$copies_available' WHERE BookId='$book_id'";
    if (mysqli_query($conn, $query)) {
        header('Location: manage-books.php?success=Book updated successfully');
    } else {
        header('Location: manage-books.php?error=Error updating book: ' . mysqli_error($conn));
    }
}
?>
