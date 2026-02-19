<?php
require "config.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

if(isset($_POST['add_product'])){

    $name  = $_POST['product_name'];
    $desc  = $_POST['product_desc'];
    $price = $_POST['product_price'];

    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0){

        $imageName = time() . "_" . $_FILES['product_image']['name'];
        $tmpName   = $_FILES['product_image']['tmp_name'];
        $uploadPath = "uploads/" . $imageName;

        if(!is_dir("uploads")){
            mkdir("uploads", 0777, true);
        }

        move_uploaded_file($tmpName, $uploadPath);

        $insert = "INSERT INTO products_images 
                   (product_name, product_desc, product_price, product_image)
                   VALUES 
                   ('$name', '$desc', '$price', '$uploadPath')";

        if(mysqli_query($conn, $insert)){
            echo "<script>alert('Product Added Successfully');</script>";
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Unique Fashion - Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    display:flex;
    background:#f4f6f9;
}

/* Sidebar */
.sidebar{
    width:240px;
    height:100vh;
    background:#111827;
    color:white;
    padding:20px;
}

.sidebar h2{
    text-align:center;
    margin-bottom:30px;
    color:#facc15;
}

.sidebar ul{
    list-style:none;
}

.sidebar ul li{
    margin-bottom:10px;
}

.sidebar ul li a{
    display:block;
    padding:12px;
    color:white;
    text-decoration:none;
    border-radius:6px;
    transition:0.3s;
}

.sidebar ul li a:hover{
    background:#1f2937;
}

/* Main */
.main{
    flex:1;
    padding:20px;
}

.topbar{
    background:white;
    padding:15px;
    border-radius:8px;
    margin-bottom:20px;
    box-shadow:0 2px 5px rgba(0,0,0,0.05);
}

/* Cards */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
}

/* Form */
.form-container{
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.05);
    max-width:500px;
}

.form-container h2{
    margin-bottom:20px;
}

.form-container label{
    display:block;
    margin-bottom:5px;
    margin-top:15px;
}

.form-container input,
.form-container textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:6px;
}

.form-container button{
    margin-top:20px;
    padding:12px;
    width:100%;
    border:none;
    background:#111827;
    color:white;
    border-radius:6px;
    cursor:pointer;
    transition:0.3s;
}

.form-container button:hover{
    background:#facc15;
    color:black;
}
</style>
</head>

<body>

<div class="sidebar">
    <h2>Unique Fashion</h2>
    <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="dashboard.php?page=slider">🖼 Slider</a></li>
    </ul>
</div>

<div class="main">

    <div class="topbar">
        <h1>
            <?php
            if($page == 'slider'){
                echo "Add Slider";
            } else {
                echo "Dashboard";
            }
            ?>
        </h1>
    </div>

        <?php if($page == 'slider'): ?>
        <div class="form-container">
            <h2>Add Slider Item</h2>

    <form action="" method="POST" enctype="multipart/form-data">

    <label>Product Name</label>
    <input type="text" name="product_name" required>

    <label>Description</label>
    <textarea name="product_desc" rows="4" required></textarea>

    <label>Price</label>
    <input type="number" name="product_price" step="0.01" required>

    <label>Upload Product Image</label>
    <input type="file" name="product_image" required>

    <button type="submit" name="add_product">Add Product</button>

</form>
        </div>

    <?php else: ?>

        <div class="cards">
            <div class="card">
                <h3>Total Products</h3>
                <p>25</p>
            </div>

            <div class="card">
                <h3>Total Orders</h3>
                <p>12</p>
            </div>
        </div>

    <?php endif; ?>

</div>

</body>
</html>