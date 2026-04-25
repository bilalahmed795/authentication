<?php
$id=$_GET['did'];
include("connection.php");
$query=mysqli_query($connection, "SELECT * FROM students WHERE id=$id");
$data=mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Practice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<style>
    .container
    {
        margin-top: 30px;
    }
</style>
<body>
    <div class="container">
    <form action="#" method="POST">
  <div class="mb-3">
    <label for="Name" class="form-label">Name</label>
    <input type="text" class="form-control" name="name" required>
  </div>
  <div class="mb-3">
    <label for="Email" class="form-label">Email</label>
    <input type="text" class="form-control" name="email" required>
  </div>
  <div class="mb-3">
    <label for="Password" class="form-label">Password</label>
    <input type="password" class="form-control" name="password" required>
  <div>
  <button type="update" name=btn class="btn btn-primary">Update</button>
</form>

</div>

</body>
</html>

<?php
include("connection.php");
if(isset($_POST['btn'])){

$username=$_POST["name"];
$useremail=$_POST["email"];
$userpassword=$_POST["password"];

$query = mysqli_query($connection, "UPDATE `students` SET `name`='$username',`email`='$useremail',`password`='$userpassword' WHERE id=$id");
header("location:show.php");
}
?>
