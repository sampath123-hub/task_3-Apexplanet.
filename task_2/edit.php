<?php
include 'config.php';

$id = $_GET['id'];

$sql = "SELECT * FROM posts WHERE id='$id'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])){

$title = $_POST['title'];

$content = $_POST['content'];

$update = "UPDATE posts
           SET title='$title',
           content='$content'
           WHERE id='$id'";

mysqli_query($conn,$update);

header("Location: dashboard.php");

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

<h2>Edit Post</h2>

<form method="POST">

<input type="text"
name="title"
value="<?php echo $row['title']; ?>">

<textarea name="content"><?php echo $row['content']; ?></textarea>

<button type="submit" name="update">Update</button>

</form>

</div>

</body>
</html>