
<?php

// Read values from the form
$book_name = trim($_POST['BookName'] ?? '');
$author = trim($_POST['Author'] ?? '');
$genre = trim($_POST['Genre'] ?? '');
$book_description = trim($_POST['BookDescription'] ?? '');
$published_date = $_POST['PublishedDate'] ?? '';
$rating = $_POST['Rating'] ?? '';

// Validate input
if (
    $book_name === '' ||
    $author === '' ||
    $genre === '' ||
    $book_description === '' ||
    $published_date === '' ||
    !is_numeric($rating) ||
    $rating < 1 ||
    $rating > 10
) {
    exit("Invalid input. Please complete all fields and enter a rating between 1 and 10.");
}

// Validate publication date
$date = DateTime::createFromFormat('!Y-m-d', $published_date);

if (!$date || $date->format('Y-m-d') !== $published_date) {
    exit("Invalid publication date.");
}

// Connect to database
include("db.php");

// Build SQL statement
$sql = "INSERT INTO scifi_books
        (book_name, author, genre, book_description, published_date, rating)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = mysqli_prepare($mysqli, $sql);

if (!$stmt) {
    exit("Database error: " . htmlspecialchars($mysqli->error));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssi",
    $book_name,
    $author,
    $genre,
    $book_description,
    $published_date,
    $rating
);

// Run SQL statement
if (mysqli_stmt_execute($stmt)) {

    // Redirect to book list
    header("Location: list-books.php");
    exit();

} else {
    echo "SQL error: " . htmlspecialchars(mysqli_stmt_error($stmt));
}

?>
