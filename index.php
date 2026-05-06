<!DOCTYPE html>
<html>
<head>
<title>Employee Form</title>
</head>
<body>
    <?php
    $conn = mysqli_connect("localhost", "root","","employee");
    if (!$conn) {
    die("Connection failed:-".mysqli_connect_error());
    }
    ?>

<h1>Employee Form</h1>
<form method="POST" action="dashboard.php">

    Employee ID: <br>
    <input type="text" name="emp_id" required><br><br>
    Name: <br> 
    <input type="text" name="name" required><br><br>
    Department: <br>
    <input type="checkbox" name="department[]" value="HR"> HR
    <input type="checkbox" name="department[]" value="IT"> IT
    <input type="checkbox" name="department[]" value="Sales"> Sales
    <br><br>
    Age: <br>
    <input type="number" name="age"><br><br>
    Date of Birth: <br>
    <input type="date" name="dob"><br><br>

    Joining Date: <br>
    <input type="date" name="joining_date"><br><br>

    <input type="submit" value="Submit">

</form>


</body>
</html>