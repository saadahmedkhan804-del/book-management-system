
<?php
// Connect to database
include("db.php");

// Get all books
$sql = "SELECT * FROM scifi_books ORDER BY published_date";

$results = mysqli_query($mysqli, $sql);

if (!$results) {
    exit("Database error. Please try again.");
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Sci-Fi Books Collection</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
    rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <!-- Website heading -->
    <h1 class="mb-3">Sci-Fi Books Collection</h1>

    <!-- AJAX Live Search -->
    <h3>Live Book Search</h3>

    <div class="mb-3">

        <input type="text"
               class="form-control"
               id="searchBox"
               placeholder="Start typing a book title...">

        <div id="results" class="mt-3"></div>

    </div>

    <!-- Add Book -->
    <div class="mb-3">

        <a href="add-book-form.php"
           class="btn btn-primary">
            Add a Book
        </a>

        <a href="advanced-search.php"
           class="btn btn-info">
            Advanced Search
        </a>

    </div>

    <!-- Standard Search -->
    <form action="search-books.php"
          method="post"
          class="d-flex gap-2 mb-4">

        <input type="text"
               name="keywords"
               class="form-control"
               placeholder="Search books..."
               required>

        <button type="submit" class="btn btn-secondary">
            Search
        </button>

    </form>

    <!-- Main Book Table -->
    <h3>All Sci-Fi Books</h3>

    <div class="table-responsive">

        <table class="table table-striped table-bordered">

            <thead class="table-dark">

                <tr>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Publication Date</th>
                    <th>Rating</th>
                    <th>Actions</th>
                </tr>

            </thead>

            <tbody>

                <?php while ($a_row = mysqli_fetch_assoc($results)): ?>

                <tr>

                    <td>
                        <a href="book-details.php?id=<?=(int)$a_row['book_id']?>">
                            <?=htmlspecialchars($a_row['book_name'])?>
                        </a>
                    </td>

                    <td>
                        <?=htmlspecialchars($a_row['author'])?>
                    </td>

                    <td>
                        <?=htmlspecialchars($a_row['genre'])?>
                    </td>

                    <td>
                        <?=htmlspecialchars($a_row['published_date'])?>
                    </td>

                    <td>
                        <?=htmlspecialchars((string)$a_row['rating'])?>
                    </td>

                    <td>

                        <!-- Edit Button -->
                        <a href="edit-book.php?id=<?=(int)$a_row['book_id']?>"
                           class="btn btn-sm btn-warning mb-1">
                            Edit
                        </a>

                        <!-- Delete Button -->
                        <a href="delete-book.php?id=<?=(int)$a_row['book_id']?>"
                           class="btn btn-sm btn-danger mb-1">
                            Delete
                        </a>

                    </td>

                </tr>

                <?php endwhile; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- AJAX Live Search JavaScript -->
<script>

document.getElementById("searchBox").addEventListener("keyup", doSearch);

function doSearch() {

    let keywords = document.getElementById("searchBox").value.trim();

    let resultsBox = document.getElementById("results");

    if (keywords.length < 2) {
        resultsBox.textContent = "Type at least 2 characters.";
        return;
    }

    // Loading spinner
    resultsBox.innerHTML = `
        <div class="d-flex align-items-center gap-2 mt-3">
            <div class="spinner-border spinner-border-sm text-primary"
                 role="status">
            </div>
            <span>Searching books...</span>
        </div>
    `;

    // Fetch data from PHP
    fetch("ajax.php?search=" + encodeURIComponent(keywords))

        .then(response => {

            if (!response.ok) {
                throw new Error("Server error");
            }

            return response.json();

        })

        .then(response => {

            resultsBox.innerHTML = "";

            if (response.length === 0) {
                resultsBox.textContent = "No books found.";
                return;
            }

            // Create results table
            let table = document.createElement("table");

            table.className = "table table-striped table-bordered";

            let thead = document.createElement("thead");

            thead.innerHTML = `
                <tr>
                    <th>Book Name</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Publication Date</th>
                    <th>Rating</th>
                </tr>
            `;

            table.appendChild(thead);

            let tbody = document.createElement("tbody");

            response.forEach(book => {

                let row = document.createElement("tr");

                let nameCell = document.createElement("td");

                let link = document.createElement("a");

                link.href = "book-details.php?id=" +
                    encodeURIComponent(book.book_id);

                link.textContent = book.book_name;

                nameCell.appendChild(link);

                let authorCell = document.createElement("td");
                authorCell.textContent = book.author;

                let genreCell = document.createElement("td");
                genreCell.textContent = book.genre;

                let dateCell = document.createElement("td");
                dateCell.textContent = book.published_date;

                let ratingCell = document.createElement("td");
                ratingCell.textContent = book.rating;

                row.append(
                    nameCell,
                    authorCell,
                    genreCell,
                    dateCell,
                    ratingCell
                );

                tbody.appendChild(row);

            });

            table.appendChild(tbody);

            resultsBox.appendChild(table);

        })

        .catch(error => {

            resultsBox.textContent =
                "Search error. Please try again.";

            console.error(error);

        });

}

</script>

</body>
</html>
