<?php
require "connect.php";

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header("Location: index.php");
    exit;
}

$sql = "SELECT bookID, title, pages from exam_books WHERE bookID= ?";
$stmt = $conn->prepare($sql);
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    exit("Book not found");
}

$title = $book["title"];
$pages = $book["pages"];
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST['title'] ?? "");
    $pages = trim($_POST['pages'] ??"");

    if ($title === "") {
        $error = "Title is required.";
    }

    if (!is_numeric($pages)) {
        $error = "Enter Page Number.";
    }

    if ($error === "") {
        try {
            $sql = "UPDATE exam_books SET title=?, pages=? WHERE bookID=?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$title, $pages, $id]);
            header("Location: index.php");
            exit;
        } catch(PDOException $e) {
          echo "Error updating record: " .$sql . "<br>" . $e->getMessage();
      }
  }

}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Update Book</title>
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

