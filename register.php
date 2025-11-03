<!-- PHP code starts from here -->
<?php
include('db.php');
$info = "";


if(isset($_POST['submit'])){
  $Name = $_POST['name'];
  $Email = $_POST['email'];
  $password = $_POST['password'];
  $parent = $_POST['parentnumber'];
  $another = $_POST['anothernumber'];

  $confirmPassword = $_POST['coinfirmpassword'];


if ($password !== $confirmPassword) {
    $info = "<p style='color:red;'>Passwords do not match. Please try again.</p>";
}
else {
   $check_email = "SELECT * FROM users WHERE email='$Email'";
   $res = mysqli_query($conn, $check_email);
   if (mysqli_num_rows($res) > 0) {
       $info = "<p style='color:red;'>Email already exists. Please use a different email.</p>";
   } else {
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
       $insert_query = "INSERT INTO users (username, email, pass, parentnumber, anothernumber ) VALUES ('$Name', '$Email', '$hashed_password', '$parent', '$another')";
       if (mysqli_query($conn, $insert_query)) {
           $info = "<p style='color:green;'>Registration successful!</p>";
       } else {
           $info = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
       }
   }
}
}
?>

<!-- PHP code ends here -->


<!-- Code for HTML form starts from here -->

<html>
    <head>


        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <title>Form Submission</title>
    </head>
    <body>
        
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-12 col-lg-4" style="width: 70%;">
                <div class="card shadow">
                    <div class="card-header bg-success text-white text-center">
                        <h3 class="mb-0">Registeration Page</h3>
                    </div>
                    <div class="card-body">
        <form action="" method="post">
                                        <div class="row">

                            <div class="mb-3">
                                <label for="User Name" class="form-label">Username</label>
                                <input type="text" class="form-control" id="confirmPassword" name="name" placeholder="Enter your use name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="confirmPassword" name="email" placeholder="Enter your E-mail" required>
                            </div>
                            <div class="mb-3">
                                <label for="Password" class="form-label">Password</label>
                                <input type="text" class="form-control" id="confirmPassword" name="password" placeholder="Enter your Password" required>
                            </div>
                            <div class="mb-3">
                                <label for="Parent Number" class="form-label">Parent Number</label>
                                <input type="number" class="form-control" id="confirmPassword" name="parentnumber" placeholder="Enter your parent number" required>
                            </div>
                            <div class="mb-3">
                                <label for="Another Number" class="form-label">Another Number</label>
                                <input type="number" class="form-control" id="confir" name="anothernumber" placeholder="Enter another number" required>
                            </div>
                            <div class="mb-3">
                                <label for="Coinfirm Password" class="form-label">Coinfirm Password</label>
                                <input type="text" class="form-control" id="confirmPassword" name="coinfirmpassword" placeholder="Enter another number" required>
                            </div>
                                        <?php echo $info; ?>

                            <div class="d-grid">
                                <button type="submit" name="submit" class="btn btn-success">Register</button>

        </form>
        </body>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</html>
<!-- Code for HTML form ends here -->
