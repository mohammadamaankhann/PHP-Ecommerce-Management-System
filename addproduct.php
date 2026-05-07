<?php
include('db_config.php');
session_start();

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($con, $_POST['name']);
    $cate = mysqli_real_escape_string($con, $_POST['catname']);
    $desrp = mysqli_real_escape_string($con, $_POST['desc']);
    $price = mysqli_real_escape_string($con, $_POST['price']);

    $file_name = $_FILES['Fimage']['name'];
    $file_tmpname = $_FILES['Fimage']['tmp_name'];

    $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $extensions = array('jpg', 'png', 'jfif', 'jpeg');
    
    if (in_array($file_ext, $extensions) === false) {
        $error = "The file extension is not valid";
    }

    if (empty($error)) {
        if (move_uploaded_file($file_tmpname, "doc/" . $file_name)) {
            $query = "INSERT INTO `new_product`(`name`, `category`, `description`, `price`, `image`) VALUES ('$title','$cate','$desrp','$price','$file_name')";
            $validate = mysqli_query($con, $query);
            if ($validate) {
                $success_msg = "Product uploaded successfully!";
            } else {
                $error_msg = "Database Error: " . mysqli_error($con);
            }
        } else {
            $error_msg = "Failed to upload image.";
        }
    } else {
        $error_msg = $error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DASHMIN - Admin Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <style>
        .product-card {
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .product-img {
            height: 200px;
            object-fit: cover;
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 bg-light min-vh-100 p-3">
                <h3 class="text-primary mb-4"><i class="fa fa-hashtag me-2"></i>DASHMIN</h3>
                <div class="nav flex-column nav-pills">
                    <a href="index.php" class="nav-link">Home</a>
                    <a href="addproduct.php" class="nav-link active">Add Product</a>
                    <a href="carts.php" class="nav-link">View Orders</a>
                </div>
            </div>
            
            <div class="col-md-9 p-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Add New Product</h4>
                    </div>
                    <div class="card-body">
                        <?php if(isset($success_msg)) echo "<div class='alert alert-success'>$success_msg</div>"; ?>
                        <?php if(isset($error_msg)) echo "<div class='alert alert-danger'>$error_msg</div>"; ?>
                        
                        <form action="addproduct.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Product Name</label>
                                    <input type="text" name="name" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Category</label>
                                    <select name="catname" class="form-select" required>
                                        <option value="">Select Category</option>
                                        <?php
                                        $sql = 'SELECT * FROM `jewellery`';
                                        $val_cat = mysqli_query($con, $sql);
                                        while ($data = mysqli_fetch_assoc($val_cat)) {
                                            echo "<option value='{$data['id']}'>{$data['name']}</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-12 mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea name="desc" class="form-control" rows="3" required></textarea>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Price</label>
                                    <input type="number" name="price" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Product Image</label>
                                    <input type="file" name="Fimage" class="form-control" required>
                                </div>
                            </div>
                            <button type="submit" name="submit" class="btn btn-primary">Add Product</button>
                        </form>
                    </div>
                </div>

                <h4 class="mb-4">Current Products</h4>
                <div class="row">
                    <?php
                    $query = "SELECT * FROM `new_product` ORDER BY id DESC";
                    $res = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                        <div class="col-md-4">
                            <div class="card product-card h-100">
                                <img src="<?php echo "doc/" . $row['image']; ?>" class="card-img-top product-img" alt="...">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                    <p class="text-muted mb-1 small">Price: $<?php echo $row['price']; ?></p>
                                    <p class="card-text small text-truncate"><?php echo htmlspecialchars($row['description']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>