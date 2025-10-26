<?php
session_start();
include 'db.php';

$result = $conn->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY posts.created_at DESC");
?>

<a href="add.php">Add Post</a> | 
<a href="logout.php">Logout</a>
<hr>

<?php while ($row = $result->fetch_assoc()): ?>
    <h2><?php echo $row['title']; ?></h2>
    <p><?php echo $row['content']; ?></p>
    <small>By <?php echo $row['username']; ?> on <?php echo $row['created_at']; ?></small><br>
    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> | 
    <a href="delete.php?id=<?php echo $row['id']; ?>">Delete</a>
    <hr>
<?php endwhile; ?>
