
<!DOCTYPE html>
<html>
<head>
    <title>Student Information</title>
</head>
<body>

<h2>Student Information Form</h2>

<form method="POST">

    <label>Student Name:</label>
    <input type="text" name="student_name">
    <br><br>

    <label>Age:</label>
    <input type="number" name="age">
    <br><br>

    <label>Email:</label>
    <input type="email" name="email">
    <br><br>

    <label>Department:</label>
    <input type="text" name="department">
    <br><br>

    <button type="submit" name="submit">Submit</button>

</form>

<?php

if (isset($_POST["submit"])) {

    $student_name = $_POST["student_name"];
    $age = $_POST["age"];
    $email = $_POST["email"];
    $department = $_POST["department"];

    echo "<h2>Student Information</h2>";

    echo "Name: " . $student_name . "<br>";
    echo "Age: " . $age . "<br>";
    echo "Email: " . $email . "<br>";
    echo "Department: " . $department . "<br>";
}

?>

</body>
</html>

