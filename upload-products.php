<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['product_name'];
    $price = $_POST['product_price'];
    $desc = $_POST['product_desc'];

    $image = $_FILES['product_image']['name'];
    $tmp = $_FILES['product_image']['tmp_name'];

    $folder = "uploads/" . $image;

    move_uploaded_file($tmp, $folder);

    $sql = "INSERT INTO products (product_name, product_price, product_desc, product_image)
            VALUES ('$name', '$price', '$desc', '$image')";

    if (mysqli_query($conn, $sql)) {
        echo "Product Added Successfully";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>