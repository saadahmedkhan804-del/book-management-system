
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add a Sci-Fi Book</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <h1>Add a Sci-Fi Book</h1>

    <form action="add-book.php" method="post">

        <div class="mb-3">
            <label class="form-label">Book Name</label>
            <input type="text" class="form-control"
            name="BookName" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Author</label>
            <input type="text" class="form-control"
            name="Author" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" class="form-control"
            name="Genre" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control"
            name="BookDescription" rows="5" required></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Publication Date</label>
            <input type="date" class="form-control"
            name="PublishedDate" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rating (1-10)</label>
            <input type="number" class="form-control"
            name="Rating" min="1" max="10" required>
        </div>

        <input type="submit" class="btn btn-primary"
        value="Add Book">

        <a href="list-books.php" class="btn btn-secondary">
            Back to Books
        </a>

    </form>

</div>

</body>
</html>
