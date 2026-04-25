<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
  <a href=show.php></a>
    <section class="vh-100 gradient-custom">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card bg-dark text-white" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">

            <div class="mb-md-5 mt-md-4 pb-5">

              <h2 class="fw-bold mb-2 text-uppercase">Registraion</h2>
              <p class="text-white-50 mb-5">Please registration!</p>

              <form action="#" method="POST" enctype="multipart/form-data">

              <div data-mdb-input-init class="form-outline form-white mb-4">
                <input type="name" name=name placeholder="Enter your Name" id="typeEmailX" class="form-control form-control-lg" />
              </div>
              <div data-mdb-input-init class="form-outline form-white mb-4">
                <input type="email" name=email placeholder="Enter your Email"id="typeEmailX" class="form-control form-control-lg" />
              </div>

              <div data-mdb-input-init class="form-outline form-white mb-4">
                <input type="password" name=password placeholder="Enter your password" id="typePasswordX" class="form-control form-control-lg" />
              </div>
               <div data-mdb-input-init class="form-outline form-white mb-4">
                <input type="file" name="images_names" id="images" class="form-control form-control-lg" />
              </div>

        

              <button data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-light btn-lg px-5" name="btn" type="submit">Registration</button><br><br>

               <a href="show.php" button data-mdb-button-init data-mdb-ripple-init class="btn btn-outline-light btn-lg px-5" type="submit">show page</button></a>

              <div class="d-flex justify-content-center text-center mt-4 pt-1">
                <a href="#!" class="text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                <a href="#!" class="text-white"><i class="fab fa-twitter fa-lg mx-4 px-2"></i></a>
                <a href="#!" class="text-white"><i class="fab fa-google fa-lg"></i></a>
              </div>

            </div>

            <div>
              <p class="mb-0">Already have an account? <a href="login.php" class="text-white-50 fw-bold">login</a>
              </p>
            </div>

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
<?php
include("connection.php");
if(isset($_POST['btn'])){

$username=$_POST["name"];
$useremail=$_POST["email"];
$userpassword=$_POST["password"];
$images_names = $_FILES['images_names']['name'];
$images_tmp = $_FILES['images_names']['tmp_name'];


move_uploaded_file($images_tmp, "images/" . $images_names);


$query = mysqli_query($connection, "INSERT INTO admin (name, email, password,images_names)VALUES ('$username', '$useremail', '$userpassword','$images_names')");


}
  ?>