
<?php
session_start();
include("db.php");

if (empty($_SESSION['delete_token'])) {
    $_SESSION['delete_token'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    $token = $_POST['token'] ?? '';

    if (!$id || !hash_equals($_SESSION['delete_token'], $token)) {
        exit("Invalid request.");
    }

    $sql = "DELETE FROM scifi_books WHERE book_id=?";
    $stmt = mysqli_prepare($mysqli, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        unset($_SESSION['delete_token']);
        mysqli_stmt_close($stmt);
        mysqli_close($mysqli);

        header("Location: list-books.php");
        exit();
    }

    exit("Unable to delete book.");
}

if (!$id) {
    exit("Invalid book ID.");
}

$sql = "SELECT book_name, author FROM scifi_books WHERE book_id=?";
$stmt = mysqli_prepare($mysqli, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$book = mysqli_fetch_assoc($result);

if (!$book) {
    exit("Book not found.");
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Delete Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="alert alert-danger">

        <h2>Confirm Book Deletion</h2>

        <p>
            Are you sure you want to delete
            <strong><?=htmlspecialchars($book['book_name'])?></strong>
            by <?=htmlspecialchars($book['author'])?>?
        </p>

        <p>This action cannot be undone.</p>

        <form method="POST">

            <input type="hidden" name="id"
                   value="<?=htmlspecialchars((string)$id)?>">

            <input type="hidden" name="token"
                   value="<?=htmlspecialchars($_SESSION['delete_token'])?>">

            <button type="submit" class="btn btn-danger">
                Yes, Delete Book
            </button>

            <a href="list-books.php" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
mysqli_close($mysqli);
?>
