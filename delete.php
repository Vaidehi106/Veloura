<?php
include 'db.php';
$id = $_GET['id'];
$sql = "UPDATE inventory SET is_deleted = 1 WHERE id = $id";
$conn->query($sql);
header("Location: index.php");
?>
