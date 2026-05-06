<?php
$conn = mysqli_connect("localhost", "root", "", "employee");

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM employeesdata WHERE id=$id");
$row = mysqli_fetch_assoc($result);
?>

<form method="POST">
    Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br>
    Age: <input type="number" name="age" value="<?php echo $row['age']; ?>"><br>

    <input type="submit" name="update" value="Update">
</form>

<?php
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $age = $_POST['age'];

    $sql = "UPDATE employeesdata SET name='$name', age='$age' WHERE id=$id";
    mysqli_query($conn, $sql);

    header("Location: dashboard.php");
}
?>