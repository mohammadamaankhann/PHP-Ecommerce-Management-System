<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";
$con=mysqli_connect($server, $username, $password, $database);
if($con){
    echo"connected";
}else{
    die("sorry".mysqli_connect_error());
}
if (isset($_GET["id"])) {
$id= $_GET["id"];
$sql = " DELETE FROM  `new_product1` WHERE id='$id'";




$result=mysqli_query($con, $sql);
if($result){
    echo "updated";
    header("location:show_cosmetic_product.php");
    exit();
}else{
    echo "sorry not updated";
}
}
?>
