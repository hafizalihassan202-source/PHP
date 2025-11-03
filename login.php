<?php
session_start();
include('db.php');

$info = "";
if(isset($_POST['login'])){
  $Email = $_POST['email'];
  $Password = $_POST['password'];

   $check_email = "SELECT * FROM users WHERE email='$Email'";
   $res = mysqli_query($conn, $check_email);
   if (mysqli_num_rows($res) > 0) {
       $row = mysqli_fetch_assoc($res);
       if (password_verify($Password, $row['pass'])) {
           $info = "<p style='color:green;'>Login successful!</p>";
           header("Location: product.php");
           $_SESSION['user_id'] = $row['id'];
           exit();
       } else {
           $info = "<p style='color:red;'>Incorrect password. Please try again.</p>";
       }
   } else {
       $info = "<p style='color:red;'>Email not found. Please register first.</p>";
   }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <title>Document</title>
</head>
<body>
     <form action="" method="post">
            
            
            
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
            <div class=" mb-3">
            <label for="email">Email:</label><br>
            <input type="email" id="email" class="form-control" name="email" required placeholder="Enter your email">
            </div>
            <div class=" mb-3">
            <label for="password">Password</label><br>
            <input type="password" id="password" class="form-control" name="password" required placeholder="Enter your password">
            </div>
           
            <?php echo $info; ?>
            <div class="d-grid">
            <input type="submit" value="Submit" name="login">
            <a href="register.php">Signup</a>

        </form>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>