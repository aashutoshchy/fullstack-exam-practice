<?php
require 'connect.php';

try {
  $sql = "SELECT bookID, title, pages FROM exam_books";
  $result = $conn->query($sql);
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
$conn = null;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Exam Books</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <nav>
      <h1>Exam Books</h1>
      <ul>
        <li>Add Books</li>
      </ul>
    </nav>
  </header>

  <main>
  <table>
    <tr class="books-header">
      <th>Title</th>
      <th>Pages</th>
    </tr>
    <?php foreach ($result as $book): ?>
      <tr>
        <td><?= htmlspecialchars($book["title"]) ?></td>
        <td><?= $book["pages"] ?></td>
        <td><a href="delete.php?id=<?= (int) $book["bookID"] ?>">Delete</a></td>
        <td><a href="edit.php?id=<?= (int) $book["bookID"] ?>">Edit</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <h2>Want to add books?</h2> <a href="add.php">Click Here</a>
</main>
<footer>&copy; Aashutosh Chaudhary</footer>
</body>
</html>
