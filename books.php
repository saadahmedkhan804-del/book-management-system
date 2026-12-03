
<?php

// Load Twig
require_once __DIR__ . '/../vendor/autoload.php';

// Set up Twig environment
$loader = new \Twig\Loader\FilesystemLoader(__DIR__);
$twig = new \Twig\Environment($loader);

// Connect to the existing Sci-Fi Books database
require_once __DIR__ . '/../db.php';

// Retrieve books
$sql = "SELECT * FROM scifi_books ORDER BY published_date";
$results = mysqli_query($mysqli, $sql);

if (!$results) {
    exit("Database query failed.");
}

// Count records
$num_rows = mysqli_num_rows($results);

// Render the Twig template
echo $twig->render('books.html', [
    'num_rows' => $num_rows,
    'results' => $results
]);

?>
