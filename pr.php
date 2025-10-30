<!-- PHP code starts from here -->
<?php
include('db.php');

$info = "";

if(isset($_POST['submit'])){
  $Name = $_POST['name'];
  $Email = $_POST['email'];
  $password = $_POST['password'];
  $parent = $_POST['parent_number'];
  $another = $_POST['another_number'];
  $ConfirmPassword = $_POST['confirm_password'];


if ($Password !== $ConfirmPassword) {
    $info = "<p style='color:red;'>Passwords do not match. Please try again.</p>";
}
else {
   $check_email = "SELECT * FROM users WHERE email='$Email'";
   $res = mysqli_query($conn, $check_email);
   if (mysqli_num_rows($res) > 0) {
       $info = "<p style='color:red;'>Email already exists. Please use a different email.</p>";
   } else {
    $hashed_password = password_hash($Password, PASSWORD_BCRYPT);
       $insert_query = "INSERT INTO users (username, email, pass, parentnumber, anotherphone) VALUES ('$Name', '$Email', '$hashed_password', '$parent', '$another')";
       if (mysqli_query($conn, $insert_query)) {
           $info = "<p style='color:green;'>Registration successful!</p>";
           header("Location: login.php");
           exit();
       } else {
           $info = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
       }
   }
}
}
?>

<!-- PHP code ends here -->
