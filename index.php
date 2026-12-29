<?php
require 'connect.php';
try {
  $sql = "SELECT bookID, title, pages FROM exam_books";
  // Execute the SQL query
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
  <title>Page Title</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

 <table>
  <tr>
    <th>Book Id</th><th>Title</th><th>Pages</th>
  </tr>
  <?php foreach ($result as $book): ?>
    <tr>
      <td><?= $book['bookID'] ?></td>
      <td><?= htmlspecialchars($book['title']) ?></td>
      <td><?= $book['pages'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<form method="post" action="add.php">
  <label for="bookTitle">Title:</label><br>
  <input type="text" id="bookTitle" name="title" value=""><br>
  <label for="bookPage">Page No:</label><br>
  <input type="text" id="bookPage" name="pages" value=""><br><br>
  <input type="submit" value="Submit">
</form>
</body>
</html>
