<?php
session_start();

if(!isset($_SESSION["name"])){
    header("Location: login.php");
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
    <a href="logout.php">logout</a>
    <h1>bilal</h1>
     <a href="registration.php"></a>
</body>
</html>