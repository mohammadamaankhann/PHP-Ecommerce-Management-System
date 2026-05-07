<?PHP
error_reporting(0);
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";

// Create connection
$con = mysqli_connect($server, $username, $password, $database);
session_start();


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>DASHMIN - Bootstrap Admin Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
<div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="index.php" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>DASHMIN</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/admin1.png" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h4 class="mb-0">Azan Jutt</h4>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="index.html" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <!-- jewlery category  -->
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Jewllery</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="add_category_jewllery.php" class="dropdown-item">add category</a>
                            <a href="show_category_jewllery.php" class="dropdown-item">show category</a>
                            <a href="add_jew_product.php" class="dropdown-item">add jewellery product</a>
                            <a href="show_jewellery_product.php" class="dropdown-item">Show jewellery product</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Cosmetic</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="add_category_cosmetic.php" class="dropdown-item">add category</a>
                            <a href="show_category_cosmetic.php" class="dropdown-item">show category</a>
                            <a href="add_costmetic_product.php" class="dropdown-item">Add Cosmetic Product</a>
                            <a href="show_cosmetic_product.php" class="dropdown-item">Show Cosmetic product</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>Contact</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="contact_form.php" class="dropdown-item">Contact form</a>
                            
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>User</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="user.php" class="dropdown-item">User </a>
                            
                        </div>
                    </div>

                    

                   
                   
                    
                </div>
            </nav>
        </div>
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-envelope me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Message</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/admin1.png" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/admin1.png" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/admin1.png" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all message</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-bell me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Notificatin</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Profile updated</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">New user added</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Password changed</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all notifications</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="img/admin1.png" alt="" style="width: 40px; height: 40px;">
                           
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">My Profile</a>
                            <a href="#" class="dropdown-item">Settings</a>
                            <a href="logout.php" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->


        <!-- form  -->
        <?php
    $con = mysqli_connect('localhost', 'root', '', 'crudoperation');
    // $select = "SELECT * FROM `new_product`";
    // $validate = mysqli_query($con,$select);
    if (isset($_POST['submit'])) {
        $title = $_POST['name'];
        $cate = $_POST['catname'];
        $desrp = $_POST['desc'];
        $price = $_POST['price'];

        $file_name = $_FILES['Fimage']['name'];
        $file_tmpname = $_FILES['Fimage']['tmp_name'];


        echo $title . "<br>";
        echo $cate . "<br>";
        echo $desrp . "<br>";
        echo $price . "<br>";

        echo $file_name . "<br>";
        echo $file_tmpname . "<br>";

        $file_ext = strtolower(end(explode('.', $_FILES['Fimage']['name'])));
        $extensions = array('jpg', 'png','jfif');
        if (in_array($file_ext, $extensions) == false) {
            $error = "The file extension is not valid";
        }

        if (empty($error) == true) {
            $upload = move_uploaded_file($file_tmpname, "doc/" . $file_name);
            $query = " INSERT INTO `new_product`(`name`, `category`, `description`, `price`, `image`) VALUES ('$title','$cate','$desrp','$price','$file_name')";
            $validate = mysqli_query($con, $query);
            if ($validate) {
                echo "uploaded successfully!";
            } else {
                echo "not uploaded";
            }
        }
      
    }
    ?>
    <!-- 
//form// -->
<div class="container">
    <div class="position-relative">
    <div class="position-absolute top-60 start-30">
    
                <form action="" method="POST" enctype="multipart/form-data">
                    <label for="">Product name</label>
                    <input type="text" name="name" class="form-control">
                    <br>
                    <br>
                    <label for="">Product Category</label>
                    <select id="Name" name="catname" class="form-control">
                        <option value="">Chose Any one</option>
                        <?php
                        $sql = 'SELECT * FROM  `new_category`';
                        $validate = mysqli_query($con, $sql);
                        while ($data = mysqli_fetch_assoc($validate)) { ?>
                            <option value="<?php echo $data['cat_id'] ?>"><?php echo $data['cat_name'] ?></option>
                        <?php
                        }
                        ?>
                    </select>
                    <br>
                    <br>
                    <label for="">Product description</label>
                    <input class="form-control" type="text" name="desc">
                    <br>
                    <br>
                    <label for=""> Price</label>
                    <input class="form-control" type="number" name="price">
                    <br>
                    <br>
                    <label for="">Product Covering</label>
                    <input class="form-control" type="file" name="Fimage">
                    <br>
                    <br>
                    <input type="submit" name="submit" class="btn btn-info">

                </form>
    </div>
    </div>
    </div>
    <?php
    $query = "SELECT * FROM `new_product`";
    $validate = mysqli_query($con, $query);
    if (mysqli_num_rows($validate) > 0) {
        while ($calling = mysqli_fetch_assoc($validate)) {
    ?>
            <!-- Card Container -->
           

    <?php
        }
    }
    ?>
       
    
        

        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>