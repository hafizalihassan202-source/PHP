<?php
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$info = "";

if (isset($_POST['add_product']))
{
    $name = $_POST['productName'] ?? '';
$price = $_POST['price'] ?? '';
$description = $_POST['description'] ?? '';
$discount = $_POST['discount'] ?? '';
$image = $_POST['image'] ?? '';
$post_id = $_SESSION['user_id'];
 {
    $insert_product = "INSERT INTO products (productName, price, description, discount, image,  user_id) VALUES ('$name', '$price', '$description', '$discount',$image, '$post_id')";
    if (mysqli_query($conn, $insert_product)) {
        $info = "<p style='color:green;'>Product added successfully!</p>";
    } else {
        $info = "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }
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
            
        <label for="name">Product Name</label>
        <input type="text" id="name" name="productName" required placeholder="Enter product name">
</div>
<div class=" mb-3">
        <label for="price">Price</label>
        <input type="number" id="price" name="price" required placeholder="Enter price">
</div>

<div class=" mb-3">
        <label for="description">Description</label>
        <textarea id="description" name="description" require placeholder="Enter product description"></textarea>
</div>
<div class=" mb-3">
        <label for="discount">Discount [%]</label>
        <input type="number" id="discount" name="discount" required placeholder="Enter discount percentage">
        </div>
        <div class=" mb-3">
        <label for="after_discount">Image</label>
        <input type="file" id="after_discount" name="image" required placeholder="Enter price after discount">
        </div>
        <div class="d-grid">
        <input type="submit" value="Add Product" name="add_product">
    </form>


            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body> 
</html>