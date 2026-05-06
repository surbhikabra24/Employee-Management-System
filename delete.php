<?php
$conn = mysqli_connect("localhost", "root", "", "employee");

$id = $_GET['id'];

$sql = "DELETE FROM employeesdata WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: dashboard.php");
?>