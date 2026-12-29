<?php
require 'connect.php';

$title = $pages = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = trim($_POST["title"]);
  $pages = trim($_POST["pages"]);

  if ($title === "") {
    $error = "Title is required";
  }

  if (!is_numeric($pages) || $pages <= 0) {
    $error = "Page Number must be greater than 0.";
  }

  if ($error == "") {
    try {
      $sql = "INSERT INTO exam_books (title, pages) VALUES (?, ?)";
      $stmt = $conn->prepare($sql);
      $stmt->execute([$title, $pages]);
      header("Location: index.php");
      echo "New records created successfully";
    } catch(PDOException $e) {
      echo "Error: " . $e->getMessage();
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Add Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <p>
    <?= htmlspecialchars($error) ?>
  </p>
  <form method="post">
    <label for="titleInput">Book Title:</label><br>
    <input type="text" id="titleInput" name="title"><br>
    <label for="pageInput">Page No:</label><br>
    <input type="text" id="pageInput" name="pages">
    <input type="submit" name="Submit">
  </form>
</body>
</html>
