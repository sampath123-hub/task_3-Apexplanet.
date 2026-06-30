<?php
include 'config.php';

if(isset($_POST['submit'])){

$title = $_POST['title'];

$content = $_POST['content'];

$sql = "INSERT INTO posts(title,content)
        VALUES('$title','$content')";

mysqli_query($conn,$sql);

header("Location: dashboard.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Post</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

<h2>Add Post</h2>

<form method="POST">

<input type="text" name="title" placeholder="Title" required>

<textarea name="content" placeholder="Content"></textarea>

<button type="submit" name="submit">Add</button>

</form>

</div>

</body>
</html>