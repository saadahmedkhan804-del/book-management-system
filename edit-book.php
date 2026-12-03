
<?php
include("db.php");

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid book ID.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['book_name'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $genre = trim($_POST['genre'] ?? '');
    $description = trim($_POST['book_description'] ?? '');
    $date = $_POST['published_date'] ?? '';
    $rating = filter_var($_POST['rating'] ?? '', FILTER_VALIDATE_INT);

    $validDate = DateTime::createFromFormat('!Y-m-d', $date);

    if (
        $name === '' || $author === '' || $genre === '' ||
        $description === '' || !$validDate ||
        $validDate->format('Y-m-d') !== $date ||
        $rating === false || $rating < 1 || $rating > 10
    ) {
        exit("Invalid details. Check all fields and try again.");
    }

    $sql = "UPDATE scifi_books
            SET book_name=?, author=?, genre=?,
                book_description=?, published_date=?, rating=?
            WHERE book_id=?";

    $stmt = mysqli_prepare($mysqli, $sql);

    mysqli_stmt_bind_param(
        $stmt, "sssssii",
        $name, $author, $genre,
        $description, $date, $rating, $id
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: list-books.php");
        exit();
    }

    exit("Unable to update book.");
}

$sql = "SELECT * FROM scifi_books WHERE book_id=?";
$stmt = mysqli_prepare($mysqli, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    exit("Book not found.");
}

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>
<div class="container mt-5">

<h1>Edit Book</h1>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Book Name</label>
        <input class="form-control" name="book_name"
               value="<?=e($book['book_name'])?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Author</label>
        <input class="form-control" name="author"
               value="<?=e($book['author'])?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Genre</label>
        <input class="form-control" name="genre"
               value="<?=e($book['genre'])?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" name="book_description"
                  required><?=e($book['book_description'])?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Publication Date</label>
        <input type="date" class="form-control"
               name="published_date"
               value="<?=e($book['published_date'])?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Rating</label>
        <input type="number" class="form-control"
               name="rating" min="1" max="10"
               value="<?=e($book['rating'])?>" required>
    </div>

    <button type="submit" class="btn btn-primary">
        Save Changes
    </button>

    <a href="list-books.php" class="btn btn-secondary">
        Cancel
    </a>

</form>
</div>
</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($mysqli);
?>
