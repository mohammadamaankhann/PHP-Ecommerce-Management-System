<?php
include('db_config.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['purchase'])) {
        $query1 = "INSERT INTO `order_manager`(`Full_Name`, `Phone_No`, `Address`, `Pay_Mode`) VALUES (?,?,?,?)";
        $stmt1 = mysqli_prepare($con, $query1);

        if ($stmt1) {
            $full_name = mysqli_real_escape_string($con, $_POST['Full_name']);
            $phone_no = mysqli_real_escape_string($con, $_POST['Phone_No']);
            $address = mysqli_real_escape_string($con, $_POST['Address']);
            $cod = mysqli_real_escape_string($con, $_POST['COD']);

            mysqli_stmt_bind_param($stmt1, "ssss", $full_name, $phone_no, $address, $cod);
            if (mysqli_stmt_execute($stmt1)) {
                $order_id = mysqli_insert_id($con);
                $query2 = "INSERT INTO `user_orders`(`Order_Id`, `Item_Name`, `Price`, `Quantity`) VALUES (?,?,?,?)";
                $success = true;
                
                foreach ($_SESSION['cart'] as $key => $values) {
                    $item_name = $values['Item_Name'];
                    $price = $values['Price'];
                    $quantity = $values['Quantity'];
                    
                    $stmt2 = mysqli_prepare($con, $query2);
                    if ($stmt2) {
                        mysqli_stmt_bind_param($stmt2, "isii", $order_id, $item_name, $price, $quantity);
                        if (!mysqli_stmt_execute($stmt2)) {
                            $success = false;
                        }
                    } else {
                        $success = false;
                    }
                }
                
                if ($success) {
                    unset($_SESSION['cart']);
                    echo "<script>alert('Order Placed Successfully'); window.location.href='index.php';</script>";
                } else {
                    echo "<script>alert('Error processing items in your order.'); window.location.href='mycart.php';</script>";
                }
            } else {
                echo "<script>alert('SQL Error: Unable to save order details.'); window.location.href='mycart.php';</script>";
            }
        } else {
            echo "<script>alert('Internal Server Error: Unable to prepare order.'); window.location.href='mycart.php';</script>";
        }
    }
}
?>
