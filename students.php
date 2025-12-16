<?php
$DB_HOST = "localhost";
$DB_USER = "root";      // cambia según tu hosting
$DB_PASS = "";          // cambia según tu hosting
$DB_NAME = "school_db";

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first = trim($_POST['first_name']);
    $last  = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $major = trim($_POST['major']);

    if ($first && $last && $email) {
        $stmt = $conn->prepare("INSERT INTO students (first_name, last_name, email, major) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $first, $last, $email, $major);
        if ($stmt->execute()) {
            header("Location: student_list.php?added=1");
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
        $stmt->close();
    } else {
        echo "Missing required fields.";
    }
}
$conn->close();
?>
<?php
require_once "config.php";
$result = $conn->query("SELECT * FROM students ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Directory</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav>
    <a href="index.html">Home</a>
    <a href="calculator.html">Calculator</a>
    <a href="about.html">About</a>
	<a href="students.php">Student directory</a>
    <a href="guestbook.html">Guestbook</a>
    <a href="bookfinder.html">Book Finder</a>
  </nav>
  <div class="container">
    <h1>Student Directory</h1>
    <?php if (isset($_GET['added'])): ?>
      <p><strong>Student added successfully!</strong></p>
    <?php endif; ?>
    <table>
      <tr><th>ID</th><th>Name</th><th>Email</th><th>Major</th><th>Actions</th></tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['first_name']." ".$row['last_name']) ?></td>
          <td><?= htmlspecialchars($row['email']) ?></td>
          <td><?= htmlspecialchars($row['major']) ?></td>
          <td>
            <a href="student_edit.php?id=<?= $row['id'] ?>">Edit</a> |
            <a href="student_delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this student?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </table>
  </div>
</body>
</html>
<?php $conn->close(); ?>
<?php
require_once "config.php";
$id = intval($_GET['id']);
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$student = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first = $_POST['first_name'];
    $last  = $_POST['last_name'];
    $email = $_POST['email'];
    $major = $_POST['major'];

    $stmt = $conn->prepare("UPDATE students SET first_name=?, last_name=?, email=?, major=? WHERE id=?");
    $stmt->bind_param("ssssi", $first, $last, $email, $major, $id);
    $stmt->execute();
    header("Location: student_list.php?updated=1");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Student</title></head>
<body>
  <h1>Edit Student</h1>
  <form method="post">
    <input type="text" name="first_name" value="<?= htmlspecialchars($student['first_name']) ?>" required>
    <input type="text" name="last_name" value="<?= htmlspecialchars($student['last_name']) ?>" required>
    <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
    <input type="text" name="major" value="<?= htmlspecialchars($student['major']) ?>">
    <button type="submit">Update</button>
  </form>
</body>
</html>
<?php
require_once "config.php";
$id = intval($_GET['id']);
$conn->query("DELETE FROM students WHERE id=$id");
header("Location: student_list.php?deleted=1");
exit;
?>
