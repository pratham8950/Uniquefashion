<?php
require "config.php";

// ---------- UPLOAD PRODUCT ----------
$product_msg = '';
$uploadedProduct = '';

if(isset($_POST['add_product'])) {

    $name  = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = mysqli_real_escape_string($conn, $_POST['product_price']);
    $desc  = mysqli_real_escape_string($conn, $_POST['product_desc']);

    if(isset($_FILES['product_image']) && $_FILES['product_image']['error'] == 0){

        $uploadDir = "uploads/products/";
        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0777, true);
        }

        $fileExt = pathinfo($_FILES['product_image']['name'], PATHINFO_EXTENSION);
        $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9_-]/", "", pathinfo($_FILES['product_image']['name'], PATHINFO_FILENAME)) . "." . $fileExt;

        $targetFile = $uploadDir . $fileName;

        if(move_uploaded_file($_FILES['product_image']['tmp_name'], $targetFile)){

            $stmt = mysqli_prepare($conn, "INSERT INTO products_data 
                (product_name, product_price, product_desc, product_image, image_type) 
                VALUES (?, ?, ?, ?, ?)");

            mysqli_stmt_bind_param($stmt, "sdsss", 
                $name, 
                $price, 
                $desc, 
                $targetFile, 
                $_FILES['product_image']['type']
            );

            if(mysqli_stmt_execute($stmt)){
                $product_msg = "Product added successfully in products_data table!";
                $uploadedProduct = $targetFile;
            } else {
                $product_msg = "Database Error: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);

        } else {
            $product_msg = "Image upload failed.";
        }
    } else {
        $product_msg = "Please upload a valid image.";
    }
}
// ---------- UPLOAD SLIDER IMAGE ----------
$slider_msg = '';
$uploadedSlider = '';

if(isset($_POST['add_slider'])){

    if(isset($_FILES['slider_image']) && $_FILES['slider_image']['error'] == 0){

        $uploadDir = "uploads/slider/";

        if(!is_dir($uploadDir)){
            mkdir($uploadDir, 0777, true);
        }

        $fileExt = pathinfo($_FILES['slider_image']['name'], PATHINFO_EXTENSION);
        $fileName = time() . "_" . preg_replace("/[^a-zA-Z0-9_-]/","", pathinfo($_FILES['slider_image']['name'], PATHINFO_FILENAME)) . "." . $fileExt;

        $targetFile = $uploadDir . $fileName;

        if(move_uploaded_file($_FILES['slider_image']['tmp_name'], $targetFile)){

            $stmt = mysqli_prepare($conn, 
                "INSERT INTO slider_images (slider_image, image_type) VALUES (?, ?)"
            );

            mysqli_stmt_bind_param($stmt, "ss", 
                $targetFile, 
                $_FILES['slider_image']['type']
            );

            if(mysqli_stmt_execute($stmt)){
                $slider_msg = "Slider image uploaded successfully!";
                $uploadedSlider = $targetFile;
            } else {
                $slider_msg = "Database insert failed: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);

        } else {
            $slider_msg = "Failed to upload image.";
        }

    } else {
        $slider_msg = "Please select a valid image.";
    }
}
?>

<div class="admin-container">

    <div class="card">
        <h2>Upload Product</h2>

        <?php if($product_msg) echo "<div class='success-msg'>$product_msg</div>"; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label>Product Name:</label>
            <input type="text" name="product_name" required>

            <label>Product Price:</label>
            <input type="number" step="0.01" name="product_price" required>

            <label>Product Description:</label>
            <textarea name="product_desc" required></textarea>

            <label>Product Image:</label>
            <input type="file" name="product_image" accept="image/*" required>

            <button type="submit" name="add_product">Add Product</button>
        </form>

        <?php if(isset($uploadedProduct)): ?>
            <h3>Preview Product:</h3>
            <img src="<?php echo htmlspecialchars($uploadedProduct); ?>" class="preview-img">
        <?php endif; ?>
    </div>


    <div class="card">
        <h2>Upload Slider Image</h2>

        <?php if($slider_msg) echo "<div class='success-msg'>$slider_msg</div>"; ?>

        <form action="" method="POST" enctype="multipart/form-data">
            <label>Slider Image:</label>
            <input type="file" name="slider_image" accept="image/*" required>

            <button type="submit" name="add_slider">Add Slider Image</button>
        </form>

        <?php if(isset($uploadedSlider)): ?>
            <h3>Preview Slider:</h3>
            <img src="<?php echo htmlspecialchars($uploadedSlider); ?>" class="preview-img">
        <?php endif; ?>
    </div>

</div>