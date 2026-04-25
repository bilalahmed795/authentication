<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<body>
  <a href=registration.php><button>registration page</button></a>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">id</th>
      <th scope="col">name</th>
      <th scope="col">email</th>
      <th scope="col">password</th>
      <th scope="col">images</th>
    </tr>
  </thead>
  <tbody>
    <?php
    include("connection.php");
    $query=mysqli_query($connection,"SELECT * from admin");
    while($row=mysqli_fetch_assoc($query)){
    ?>
    <tr>
    <td><?php echo $row['id'];?></td>
    <td><?php echo $row['name'];?></td>
    <td><?php echo $row['email'];?></td>
    <td><?php echo $row['password'];?></td>
    <td><img src="images/<?php echo $row['images_names']; ?>" width="100"></td>
     <td><a class="btn btn-success" href="edit.php?did=<?php echo $row['id']; ?>">Edit</a></td>
    <td><a class="btn btn-danger" href="delete.php?did=<?php echo $row['id']; ?>">Delete</a></td>

    
    
</tr>
<?php

    }
    ?>
    </tbody>
    </table>

</body>
</html>