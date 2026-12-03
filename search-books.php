
<h1>Search Results</h1>

<?php
// Connect to database
include("db.php");

// Read search value
$keywords = trim($_POST['keywords'] ?? '');

// Prepare search query
$sql = "SELECT * FROM scifi_books
        WHERE book_name LIKE ?
        ORDER BY published_date";

$stmt = mysqli_prepare($mysqli, $sql);

$search = "%" . $keywords . "%";

mysqli_stmt_bind_param($stmt, "s", $search);
mysqli_stmt_execute($stmt);

$results = mysqli_stmt_get_result($stmt);
?>

<table border="1">
    <tr>
        <th>Book Name</th>
        <th>Author</th>
        <th>Genre</th>
        <th>Publication Date</th>
        <th>Rating</th>
    </tr>

    <?php while($a_row = mysqli_fetch_assoc($results)): ?>
    <tr>
        <td>
            <a href="book-details.php?id=<?=$a_row['book_id']?>">
                <?=htmlspecialchars($a_row['book_name'])?>
            </a>
        </td>

        <td><?=htmlspecialchars($a_row['author'])?></td>
        <td><?=htmlspecialchars($a_row['genre'])?></td>
        <td><?=htmlspecialchars($a_row['published_date'])?></td>
        <td><?=htmlspecialchars($a_row['rating'])?></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php
if (mysqli_num_rows($results) == 0) {
    echo "<p>No books found.</p>";
}
?>

<p><a href="list-books.php">Back to all books</a></p>
