
<?php

// Return JSON data
header('Content-Type: application/json; charset=utf-8');

// Connect to database
include("db.php");

// Get search keyword
$keywords = trim($_GET['search'] ?? '');

// Prepare SQL query
$sql = "SELECT book_id, book_name, author, genre,
               published_date, rating
        FROM scifi_books
        WHERE book_name LIKE ?
        ORDER BY published_date";

$stmt = mysqli_prepare($mysqli, $sql);

if (!$stmt) {
    http_response_code(500);
    echo json_encode([]);
    exit();
}

// Bind search keyword
$search = "%" . $keywords . "%";

mysqli_stmt_bind_param($stmt, "s", $search);

// Execute query
mysqli_stmt_execute($stmt);

// Fetch results
$results = mysqli_stmt_get_result($stmt);

$books = mysqli_fetch_all($results, MYSQLI_ASSOC);

// Return JSON
echo json_encode($books);

mysqli_stmt_close($stmt);
mysqli_close($mysqli);

?>
