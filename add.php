<?php
require 'connect.php';

$title = $pages = $error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = trim($_POST["title"]);
  $pages = trim($_POST["pages"]);

  if (empty($title)) {
    $error = "Title is required!";
}

if (!is_numeric($pages) || $pages < 0) {
    $error = "Page must be more than 0";
}

if ($error == '') {
    try {
      $sql = "INSERT INTO exam_books (title, pages) VALUES (?, ?)";
  // Prepare the SQL query template
      $stmt = $conn->prepare($sql);
  // Execute with values
      $stmt->execute([$title, $pages]);
      header("Location: index.php");
      exit;
  } catch(PDOException $e) {
      echo "Error: " . $e->getMessage();
  }
}
}
?>
