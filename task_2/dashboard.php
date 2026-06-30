<?php
session_start();

include 'config.php';

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$limit = 5;

$page = isset($_GET['page']) ? $_GET['page'] : 1;

$start = ($page - 1) * $limit;

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
}

$sql = "SELECT * FROM posts
        WHERE title LIKE '%$search%'
        ORDER BY id DESC
        LIMIT $start,$limit";

$result = mysqli_query($conn,$sql);

$total_query = "SELECT COUNT(*) as total FROM posts";

$total_result = mysqli_query($conn,$total_query);

$total_row = mysqli_fetch_assoc($total_result);

$total_pages = ceil($total_row['total'] / $limit);
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container">

<h2>Dashboard</h2>

<a href="add_post.php">Add Post</a>

<a href="logout.php">Logout</a>

<br><br>

<form method="GET">

<input type="text" name="search" placeholder="Search title">

<button type="submit">Search</button>

</form>

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Action</th>
</tr>

<?php
while($row=mysqli_fetch_assoc($result)){
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['content']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

<a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<?php
for($i=1; $i<=$total_pages; $i++){

echo "<a href='dashboard.php?page=".$i."'>".$i."</a> ";

}
?>

</div>

</body>
</html>