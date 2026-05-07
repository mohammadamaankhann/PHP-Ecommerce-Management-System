<?php
include('header_new.php');

// Check if the user is not logged in
if (!isset($_SESSION['userid']) && !isset($_SESSION['admin_name'])) {
    echo "<script>window.location.href='Admin_Dashboard/login.php';</script>";
    exit();
}
?>

<style>
    .search-input {
        border: 2px solid #ccc;
        padding: 10px 20px;
        width: 100%;
        max-width: 450px;
        transition: border-color 0.3s ease-in-out;
    }
    .search-input:focus {
        outline: none;
        border-color: #FF69B4;
    }
    .search-btn {
        background-color: #FF69B4;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 30px;
        transition: background-color 0.3s ease;
    }
    .search-btn:hover {
        background-color: #FF1493;
    }
    .catimg {
        width: 100%;
        height: 250px;
        object-fit: cover;
        margin-top: 20px;
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <img src="shop.png" class="image-fluid jimage mb-5" alt="">
        </div>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="shop.php" method="GET" class="search-form mb-5 d-flex gap-2">
                <input class="form-control search-input" type="search" name="query" placeholder="Search for Products" aria-label="Search" value="<?php echo isset($_GET['query']) ? htmlspecialchars($_GET['query']) : ''; ?>">
                <button class="btn search-btn" type="submit">Search</button>
            </form>
        </div>
    </div>
</div>

<div class="container">
    <?php
    $searchQuery = "";
    if (isset($_GET['query']) && !empty($_GET['query'])) {
        $searchQuery = mysqli_real_escape_string($con, $_GET['query']);
        $sql = "SELECT * FROM new_product WHERE name LIKE '%$searchQuery%'
                UNION ALL
                SELECT * FROM new_product1 WHERE name LIKE '%$searchQuery%'";
        echo '<h4 class="mb-4 text-center">Search Results for: "' . htmlspecialchars($_GET['query']) . '"</h4>';
    } else {
        $sql = "SELECT * FROM new_product
                UNION ALL
                SELECT * FROM new_product1";
    }

    $result = mysqli_query($con, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        echo '<div class="row">';
        while ($row = mysqli_fetch_assoc($result)) {
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card text-center h-100 shadow-sm border-0">
                    <img src="<?php echo 'images/' . $row['image']; ?>" class="card-img-top catimg" alt="<?php echo $row['name']; ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo $row['name']; ?></h5>
                        <p class="card-text text-primary font-weight-bold">$<?php echo $row['price']; ?></p>
                        <form action="manage_cart.php" method="POST" class="mt-auto">
                            <input type="hidden" name="Item_Name" value="<?php echo $row['name']; ?>">
                            <input type="hidden" name="Price" value="<?php echo $row['price']; ?>">
                            <button name="Add_To_Cart" type="submit" class="btn btn-dark w-100">Add to Cart</button>
                        </form>
                    </div>
                </div>
            </div>
            <?php
        }
        echo '</div>';
    } else {
        echo "<div class='text-center my-5'><h4>No products found matching your criteria.</h4></div>";
    }
    ?>
</div>

<?php
include('footer_new.php');
?>
