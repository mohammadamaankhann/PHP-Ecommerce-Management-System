<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";

// Connect to the database
$con = mysqli_connect($server, $username, $password, $database);
if (!$con) {
    die("Sorry, connection failed: " . mysqli_connect_error());
}

// Initialize variables
$name = $phone = $adress = $mode = "";

// Check if ID is set in the URL
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM `user_orders` WHERE id='$id'";
    $result = mysqli_query($con, $sql);
    
    // If the row exists, fetch data
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $name = $row["Order_Id"];
        $phone = $row["Item_Name"];
        $adress = $row["Price"];
        $mode = $row["Quantity"];
    } else {
        echo "Sorry, no record found";
    }
}

// Handle form submission
if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $phone = $_POST["no"];
    $adress = $_POST["add"];
    $mode = $_POST["mo"];

    // Update query
    $sql = "UPDATE `user_orders` SET `Order_Id` = '$name', `Item_Name` = '$phone', `Price` = '$adress', `Quantity` = '$mode' WHERE `id` = $id;";
    
    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "updated";
        header("location:carts.php");
        exit();
    } else {
        echo "Sorry, not updated. Error: " . mysqli_error($con);
    }
}
?>


<!-- Bootstrap CSS -->
<link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS -->
<style>
  #contact {
    max-width: 600px;
    margin: 50px auto;
    padding: 40px;
    border: 2px solid black;
    border-radius: 10px;
    background-color: #f9f9f9;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
  }
  
  #contact .form-control {
    border-radius: 5px;
  }
  
  #form-submit {
    background-color: #000;
    color: #fff;
    padding: 10px 20px;
    border-radius: 5px;
    transition: background-color 0.3s ease;
  }

  #form-submit:hover {
    background-color: #444;
  }

  label {
    font-weight: bold;
  }
</style>

<form id="contact" action="" method="post">
  <div class="form-group">
    <label for="name">Order ID</label>
    <input name="name" type="text" value="<?php echo isset($name) ? $name : ''; ?>" class="form-control" placeholder="Order ID">
  </div>
  
  <div class="form-group">
    <label for="email">Product Name</label>
    <input name="no" type="text" value="<?php echo isset($phone) ? $phone : ''; ?>" class="form-control" placeholder="Product Name">
  </div>
  
  <div class="form-group">
    <label for="message">Product Price</label>
    <textarea name="add" class="form-control" placeholder="Product Price" rows="1"><?php echo isset($adress) ? $adress : ''; ?></textarea>
  </div>
  
  <div class="form-group">
    <label for="message">Quantity</label>
    <textarea name="mo" class="form-control" placeholder="Quantity" rows="1"><?php echo isset($mode) ? $mode : ''; ?></textarea>
  </div>
  
  <div class="text-center">
    <button type="submit" id="form-submit" name="update" class="btn btn-dark"><i class="fa fa-paper-plane"></i> UPDATE</button>
  </div>
</form>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
