<?php
// Conexión a la base de datos MySQL
$servername = "sql203.infinityfree.com";
$username = "if0_40698739";      // cambia según tu hosting
$password = "jYNTwgJAK3pS2";          // cambia según tu hosting
$dbname = "if0_40698739_student";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insertar mensaje
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['name']);
    $message = htmlspecialchars($_POST['message']);

    $sql = "INSERT INTO messages (name, message) VALUES ('$name', '$message')";
    if ($conn->query($sql) === TRUE) {
        echo "Message added successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}

// Mostrar mensajes
$result = $conn->query("SELECT name, message, created_at FROM messages ORDER BY created_at DESC");
while($row = $result->fetch_assoc()) {
    echo "<p><strong>" . $row['name'] . ":</strong> " . $row['message'] . " <em>(" . $row['created_at'] . ")</em></p>";
}

$conn->close();
?>
