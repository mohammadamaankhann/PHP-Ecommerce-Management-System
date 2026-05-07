<?php
include('header_new.php');

// Check if the user is not logged in
if (!isset($_SESSION['userid']) && !isset($_SESSION['admin_name'])) {
    echo "<script>window.location.href='Admin_Dashboard/login.php';</script>";
    exit();
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <img src="shopp.png" class="image-fluid jimage mb-5" alt="">
        </div>
        <div class="col-12 px-5">
            <h1 class="mt-2 mb-4">Your Orders:</h1>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <div class="col-12">
            <?php
            $SELECTQUERY = "SELECT * FROM `user_orders` ORDER BY id DESC";
            $validateselec = mysqli_query($con, $SELECTQUERY);

            if ($validateselec && mysqli_num_rows($validateselec) > 0) {
            ?>
                <div class="table-responsive">
                    <table class="table table-hover border">
                        <thead class="table-dark">
                            <tr>
                                <th>Order ID</th>
                                <th>Item Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Edit</th>
                                <th>Delete</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_assoc($validateselec)) {
                                $total = $row['Price'] * $row['Quantity'];
                            ?>
                                <tr>
                                    <td><?php echo $row['Order_Id']; ?></td>
                                    <td><?php echo $row['Item_Name']; ?></td>
                                    <td>$<?php echo $row['Price']; ?></td>
                                    <td><?php echo $row['Quantity']; ?></td>
                                    <td>$<?php echo $total; ?></td>
                                    <td>
                                        <a href="orderedit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-primary">EDIT</a>
                                    </td>
                                    <td>
                                        <a href="orderdelete.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this order?')">DELETE</a>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php
            } else {
                echo "<div class='alert alert-info text-center'>You have no orders yet.</div>";
            }
            ?>
        </div>
    </div>
</div>

<?php
include('footer_new.php');
?>>
