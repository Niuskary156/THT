<?php
// Book Finder con validación y resultados claros
$query = isset($_GET['q']) ? strtolower(trim($_GET['q'])) : "";

if ($query === "") {
    echo "<p>Please enter a search term.</p>";
    exit;
}

// Cargar archivo XML
$xmlFile = "Books.xml";
if (!file_exists($xmlFile)) {
    echo "<p>Error: XML file not found.</p>";
    exit;
}

$xml = simplexml_load_file($xmlFile);

echo "<h2>Results for: " . htmlspecialchars($query) . "</h2>";

$found = false;
foreach ($xml->book as $book) {
    $title = strtolower((string)$book->title);
    if (strpos($title, $query) !== false) {
        echo "<p><strong>" . htmlspecialchars($book->title) . "</strong> by " . htmlspecialchars($book->author) . "</p>";
        $found = true;
    }
}

if (!$found) {
    echo "<p>No books found matching your search.</p>";
}
?>
