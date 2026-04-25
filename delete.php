<?php
$id=$_GET['did'];
include("connection.php");
$query=mysqli_query($connection, "DELETE FROM admin WHERE id=$id");
if($query){
    header("Location:show.php");
}
?>
