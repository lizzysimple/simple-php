<?php
$name = "Elizabeth"

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="about.php">About page</a>
    <form action="process.php">
        <input name="firstname">
        <input name="lastname">
        <input type="submit">
</form>

My name is <?php $name; ?>
    
</body>
</html>