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

    // First delete the related rows from the `new_product` table
    // Use `category` as the foreign key to match `cat_id` in the `new_category` table
    $sql_delete_child = "DELETE FROM `new_product` WHERE `category` = '$id'";

    // Execute the query to delete child rows
    $result_child = mysqli_query($con, $sql_delete_child);

    // Check if child rows are deleted successfully
    if ($result_child) {
        // Now delete the record from the `new_category` table, using `cat_id` instead of `id`
        $sql_delete_parent = "DELETE FROM  `new_category` WHERE cat_id = '$id'";
        $result_parent = mysqli_query($con, $sql_delete_parent);

        if ($result_parent) {
            echo "deleted";
            header("location:show_category_jewllery.php");
            exit();
        } else {
            echo "sorry, not deleted. Error: " . mysqli_error($con);
        }
    } else {
        echo "Failed to delete child records. Error: " . mysqli_error($con);
    }
}
?>
