<?php  
include('db.php');

if (isset($_POST['register'])) {
    $studentfirst = $_POST['1first'];
    $studentLast = $_POST['1last'];
    $parentfirst = $_POST['2first'];
    $parentLast = $_POST['2last'];
    $parentNumber = $_POST['phone'];
    $parentEmail = $_POST['email'];
    $Age = $_POST['age'];
    $sport = $_POST['sport'];

    $query = "INSERT INTO forms ( NameFirst, NameLast, ParentFirst, ParentLast, ParentNumber, Email, Age, Sport) 
    VALUES ('$studentfirst' ,'$studentLast', '$parentfirst', '$parentLast', '$parentNumber', '$parentEmail', '$Age', '$sport')";
    $result = mysqli_query($conn, $query);

    if ($result) {
       echo "Data Uploaded to database";
    }else{
        echo "Error " . mysqli_error($conn);
    }
}

?>