
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>My Form</title>

</head>
<body>

    <form method="POST" action="handle.php">
    <div>
        <label for="name">Name</label>
        <input type="text"  name="name">
    </div>
     <div>
        <label for="email">Email</label>
        <input type="email" name="email">
    </div>
     <div>
        <label for="number">Age</label>
        <input type="number"  name="age">
    </div>

    <button type="submit" name="submit">Submit</button>

    </form>

    <div>
       
        <form method="POST">
             <h3>enter the info</h3>
            <input type="text" name="name">
            <input type="text" name="fathername">
            <button type="submit" name= "submit">submit</button>
        </form>

        <?php
       
        $name=$_POST["name"];
        $fathername=$_POST["fathername"];

        echo $name . $fathername
    ?>
    php
        
        
   
    </div>
    
</body>
</html>