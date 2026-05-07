<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include('db_config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900&display=swap" rel="stylesheet">
    <title>AddressBook.com</title>
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-hexashop.css">
    <link rel="stylesheet" href="assets/css/owl-carousel.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">
</head>
<body>
    <!-- ***** Header Area Start ***** -->
    <header class="header-area header-sticky">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <nav class="main-nav">
                        <!-- ***** Logo Start ***** -->
                        <a href="index.php" class="logo">
                            <img src="assets/images/adlogo.png" style="height: 70px;">
                        </a>
                        <!-- ***** Menu Start ***** -->
                        <ul class="nav">
                            <li class="scroll-to-section"><a href="index.php">Home</a></li>
                            <li class="scroll-to-section"><a href="about.php">About Us</a></li>
                            <li class="scroll-to-section"><a href="contact.php">Contact Us</a></li>
                            <li class="scroll-to-section"><a href="Shop.php">Shop Now</a></li>
                            <li class="scroll-to-section">
                                <a href="mycart.php">
                                    <i class="fas fa-shopping-bag mr-2" style="font-size:20px; color:black;"></i>
                                    Carts (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
                                </a>
                            </li>
                            <li class="submenu">
                                <a href="javascript:;">Jewellery</a>
                                <ul>
                                    <?php
                                    $query = "SELECT * FROM `new_category`";
                                    $validate = mysqli_query($con, $query);
                                    while ($fetch = mysqli_fetch_assoc($validate)) {
                                    ?>
                                        <li><a class="dropdown-item" href="productjew.php?categoryID=<?php echo $fetch['cat_id'] ?>"><?php echo $fetch['cat_name'] ?></a></li>
                                    <?php } ?>
                                </ul>
                            </li>
                            <li class="submenu">
                                <a href="javascript:;">Cosmetic</a>
                                <ul>
                                    <?php
                                    $query = "SELECT * FROM `jewellery`";
                                    $validate = mysqli_query($con, $query);
                                    while ($fetch = mysqli_fetch_assoc($validate)) {
                                    ?>
                                        <li><a class="dropdown-item" href="productcos.php?categoryID=<?php echo $fetch['id'] ?>"><?php echo $fetch['name'] ?></a></li>
                                    <?php } ?>
                                </ul>
                            </li>
                            <?php if (!isset($_SESSION['userid']) && !isset($_SESSION['admin_name'])): ?>
                                <li class="scroll-to-section"><a href="Admin_Dashboard/signup.php">Sign Up</a></li>
                                <li class="scroll-to-section"><a href="Admin_Dashboard/login.php">Log In</a></li>
                            <?php else: ?>
                                <li class="scroll-to-section"><a href="Admin_Dashboard/logout.php">Log Out</a></li>
                            <?php endif; ?>
                        </ul>
                        <a class='menu-trigger'>
                            <span>Menu</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </header>
    <!-- ***** Header Area End ***** -->
