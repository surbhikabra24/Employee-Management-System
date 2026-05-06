<?php
$conn = mysqli_connect("localhost", "root","", "employee");

if(!$conn){
    die("Connection failed: ".mysqli_connect_error());
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $emp_id = $_POST['emp_id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $dob = $_POST['dob'];
    $joining_date = $_POST['joining_date'];
    $department = isset($_POST['department']) ? implode(",",$_POST['department']) : "";

       $sql = "INSERT INTO employeesdata(employee_id, name, department, age, dob, joining_date) VALUES ('$emp_id','$name','$department','$age', '$dob', '$joining_date')";
       
       mysqli_query($conn, $sql);
}

$showTable = mysqli_query($conn, "SELECT * FROM employeesdata");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Dashboard</title>
</head>
<body>

<h1>Employee Table</h1>

<table border="5" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Employee ID</th>
        <th>Name</th>
        <th>Department</th>
        <th>Age</th>
        <th>DOB</th>
        <th>Joining Date</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($showTable)) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['employee_id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['department']; ?></td>
        <td><?php echo $row['age']; ?></td>
        <td><?php echo $row['dob']; ?></td>
        <td><?php echo $row['joining_date']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>