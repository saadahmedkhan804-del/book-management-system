
<?php
include("db.php");

// Get book ID from URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid book ID.");
}

// Secure database query
$sql = "SELECT * FROM scifi_books WHERE book_id = ?";
$stmt = mysqli_prepare($mysqli, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$results = mysqli_stmt_get_result($stmt);
$a_row = mysqli_fetch_assoc($results);

if (!$a_row) {
    exit("Book not found.");
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Book Details</title>
</head>
<body>

<h1><?=htmlspecialchars($a_row['book_name'])?></h1>

<p><strong>Author:</strong>
<?=htmlspecialchars($a_row['author'])?></p>

<p><strong>Genre:</strong>
<?=htmlspecialchars($a_row['genre'])?></p>

<p><strong>Description:</strong>
<?=htmlspecialchars($a_row['book_description'])?></p>

<p><strong>Publication Date:</strong>
<?=htmlspecialchars($a_row['published_date'])?></p>

<p><strong>Rating:</strong>
<?=htmlspecialchars($a_row['rating'])?>/10</p>

<a href="list-books.php">Back to book list</a>

</body>
</html>
