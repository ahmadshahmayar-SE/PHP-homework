<?php

if(isset($_POST["submit"])){
   
    $name=$_POST["name"];
    $email=$_POST["email"];
    $age=$_POST["age"];

    

}





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $name  = htmlspecialchars($_POST['name'] ?? '');
        $email = htmlspecialchars($_POST['email'] ?? '');
        $age   = htmlspecialchars($_POST['age'] ?? '');

       
        echo "<div class='form-output'>";
        echo "<p><strong>Name:</strong> " . $name . "</p>";
        echo "<p><strong>Email:</strong> " . $email . "</p>";
        echo "<p><strong>Age:</strong> " . $age . "</p>";
        echo "</div>";


    ?>
</body>
</html>