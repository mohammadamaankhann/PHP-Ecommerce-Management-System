<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";
$con = mysqli_connect($server, $username, $password, $database);
if ($con) {
    echo "";
} else {
    die("Sorry " . mysqli_connect_error());
}

$name = $cat = $des = $pri = ""; // Initialize variables to avoid undefined errors

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM `new_product1` WHERE id='$id'";
    $result = mysqli_query($con, $sql);
    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $name = $row["name"];
        $cat = $row["category"];
        $des = $row["description"];
        $pri = $row["price"];
    } else {
        echo "Sorry, no record found.";
    }
}

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $cat = $_POST["cat"];
    $des = $_POST["des"];
    $pri = $_POST["pri"];

    // Print the SQL query for debugging
    $sql = "UPDATE `new_product1` SET `name` = '$name', `category` = '$cat', `description` = '$des', `price` = '$pri' WHERE `id` = $id;";
    
    // Debugging line to print the SQL query
    echo $sql;

    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "Updated";
        header("location:show_cosmetic_product.php");
        exit();
    } else {
        // Show the MySQL error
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
    <label for="name"> Name</label>
    <input name="name" type="text" value="<?php echo htmlspecialchars($name); ?>" class="form-control" placeholder="Your name" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters and spaces only)">
  </div>
  
  <div class="form-group">
    <label for="category">Category</label>
    <input name="cat" value="<?php echo htmlspecialchars($cat); ?>" type="text" id="category" class="form-control" placeholder="Category" required>
  </div>
  
  <div class="form-group">
    <label for="description">Description</label>
    <textarea name="des" class="form-control" placeholder="Description" rows="1" required><?php echo htmlspecialchars($des); ?></textarea>
  </div>
  
  <div class="form-group">
    <label for="price">Price</label>
    <textarea name="pri" class="form-control" placeholder="Price" rows="1" required><?php echo htmlspecialchars($pri); ?></textarea>
  </div>
  
  <div class="text-center">
    <button type="submit" id="form-submit" name="update" class="btn btn-dark"><i class="fa fa-paper-plane"></i> UPDATE</button>
  </div>
</form>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
