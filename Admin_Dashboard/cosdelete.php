<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";

// Create connection
$con = mysqli_connect($server, $username, $password, $database);

// Check connection
if ($con) {
    echo "connected";
} else {
    die("sorry " . mysqli_connect_error());
}

// Check if id is set in GET request
if (isset($_GET["id"])) {
    $id = $_GET["id"];

    // First delete the related rows from the `new_product1` table
    $sql_delete_child = "DELETE FROM `new_product1` WHERE `category` = '$id'";

    // Execute the query
    $result_child = mysqli_query($con, $sql_delete_child);

    // Check if child rows are deleted
    if ($result_child) {
        // Now delete the record from the `jewellery` table
        $sql_delete_parent = "DELETE FROM `jewellery` WHERE id = '$id'";
        $result_parent = mysqli_query($con, $sql_delete_parent);

        if ($result_parent) {
            echo "deleted";
            header("location:show_category_cosmetic.php");
            exit();
        } else {
            echo "sorry, not deleted. Error: " . mysqli_error($con);
        }
    } else {
        echo "Failed to delete child records. Error: " . mysqli_error($con);
    }
}
?>
