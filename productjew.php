<?php
include('header_new.php');

// Check if the user is not logged in
if (!isset($_SESSION['userid']) && !isset($_SESSION['admin_name'])) {
    // Redirect to login page
    echo "<script>window.location.href='Admin_Dashboard/login.php';</script>";
    exit();
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <img src="2.png" class="image-fluid jimage" alt="">
        </div>
    </div>
</div>

    <!-- ***** Products Area Starts ***** -->
    <section class="section" id="products">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading">
                        <h2>Our Jewellery Products</h2>
                        <span>Check out all of our products.</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
        <?php
        if (isset($_GET['categoryID'])) {
            $id = $_GET['categoryID'];
            $query = "SELECT * FROM `new_product` where category='$id'";
            $validate = mysqli_query($con, $query);

            if (mysqli_num_rows($validate) > 0) {
                while ($calling = mysqli_fetch_assoc($validate)) {
            ?>
                        <div class="col-lg-4">
                            <div class="item">
                                <div class="thumb">
                                    <div class="hover-content">
                                        <ul>
                                            <li><a href="#"><i class="fa fa-eye"></i></a></li>
                                            <li><a href="#"><i class="fa fa-star"></i></a></li>
                                            <li><a href="manage_cart.php?Item_Name=<?php echo $calling['name']; ?>&Price=<?php echo $calling['price']; ?>&Add_To_Cart=true"><i class="fa fa-shopping-cart"></i></a></li>
                                        </ul>
                                    </div>
                                    <img src="<?php echo "jwellery pci/" . $calling['image']; ?>" style="width:300px; height:300px;" alt="...">
                                </div>
                                <div class="down-content">
                                    <h5 class="card-title"><?php echo ($calling['name']); ?></h5>
                                    <p class="card-text"><strong>Price:</strong> $<?php echo ($calling['price']); ?></p>
                                    <p class="card-text"><strong>Description:</strong> <?php echo ($calling['description']); ?></p>
                                    <form action="manage_cart.php" method="POST">
                                        <input type="hidden" name="Item_Name" value="<?php echo $calling['name']; ?>">
                                        <input type="hidden" name="Price" value="<?php echo $calling['price']; ?>">
                                        <button type="submit" name="Add_To_Cart" class="btn btn-primary">Add To Cart</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php
                }
            } else {
                echo "<div class='col-12 text-center'><h4>No products found in this category.</h4></div>";
            }
        }
        ?>
            </div>
        </div>
    </section>

<?php
include('footer_new.php');
?>
