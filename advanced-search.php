
<?php
include("db.php");

$title = trim($_GET['title'] ?? '');
$author = trim($_GET['author'] ?? '');
$genre = trim($_GET['genre'] ?? '');
$year = trim($_GET['year'] ?? '');

$sql = "SELECT * FROM scifi_books
        WHERE (? = '' OR book_name LIKE ?)
        AND (? = '' OR author LIKE ?)
        AND (? = '' OR genre LIKE ?)
        AND (? = '' OR YEAR(published_date) = ?)
        ORDER BY published_date";

$stmt = mysqli_prepare($mysqli, $sql);

$titleSearch = "%$title%";
$authorSearch = "%$author%";
$genreSearch = "%$genre%";

mysqli_stmt_bind_param(
    $stmt,
    "ssssssss",
    $title, $titleSearch,
    $author, $authorSearch,
    $genre, $genreSearch,
    $year, $year
);

mysqli_stmt_execute($stmt);
$results = mysqli_stmt_get_result($stmt);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Advanced Book Search</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<h1>Advanced Sci-Fi Book Search</h1>

<form method="GET" action="advanced-search.php">

    <div class="mb-3">
        <label class="form-label">Book Title</label>
        <input type="text" name="title"
               class="form-control"
               value="<?=htmlspecialchars($title)?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Author</label>
        <input type="text" name="author"
               class="form-control"
               value="<?=htmlspecialchars($author)?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Genre</label>
        <input type="text" name="genre"
               class="form-control"
               value="<?=htmlspecialchars($genre)?>">
    </div>

    <div class="mb-3">
        <label class="form-label">Publication Year</label>
        <input type="number" name="year"
               class="form-control"
               min="1000" max="9999"
               value="<?=htmlspecialchars($year)?>">
    </div>

    <button type="submit" class="btn btn-primary">
        Search Books
    </button>

    <a href="advanced-search.php"
       class="btn btn-secondary">Clear</a>

</form>

<hr>

<h3>Search Results</h3>

<div class="table-responsive">

<table class="table table-striped table-bordered">

<thead>
<tr>
    <th>Book Name</th>
    <th>Author</th>
    <th>Genre</th>
    <th>Publication Date</th>
    <th>Rating</th>
</tr>
</thead>

<tbody>

<?php if (mysqli_num_rows($results) > 0): ?>

<?php while($book = mysqli_fetch_assoc($results)): ?>

<tr>
    <td>
        <a href="book-details.php?id=<?=$book['book_id']?>">
            <?=htmlspecialchars($book['book_name'])?>
        </a>
    </td>

    <td><?=htmlspecialchars($book['author'])?></td>
    <td><?=htmlspecialchars($book['genre'])?></td>
    <td><?=htmlspecialchars($book['published_date'])?></td>
    <td><?=htmlspecialchars($book['rating'])?></td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="5">No books found.</td>
</tr>

<?php endif; ?>

</tbody>
</table>
</div>

<a href="list-books.php" class="btn btn-secondary">
    Back to All Books
</a>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($mysqli);
?>
