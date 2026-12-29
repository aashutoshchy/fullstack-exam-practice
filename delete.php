<?php
require "connect.php";
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if($id === false || $id < 1) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
   try {
    $sql = "DELETE FROM exam_books WHERE bookID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
} catch(PDOException $e) {
    $error = "This book cannot be deleted.";
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Delete Page</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
    <div class="delete-container">
      <form class="delete-form" method="post">
          <label>Are You Sure you want to delete?</label>
          <div class="delete-menu-btns">
              <input type="submit" name="Yes">
              <a href="index.php">No</a>
          </div>
      </form>
  </div>
</body>
</html>
