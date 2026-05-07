<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";
$con=mysqli_connect($server, $username, $password, $database);
if($con){
    echo"";
}else{
    die("sorry".mysqli_connect_error());
}
if (isset($_GET["id"])) {
$id= $_GET["id"];
$sql = "SELECT * FROM `order_manager`WHERE id='$id'";

$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result)==1) {
    $row=mysqli_fetch_array($result);
    $name = $row["Full_Name"];
    $phone = $row["Phone_No"];
    $adress = $row["Address"];
    $mode = $row["Pay_Mode"];
    
    
}else{
    echo"sorry"; 
}

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $phone = $_POST["no"];
    $adress = $_POST["add"];
    $mode = $_POST["mo"];

    // Print the SQL query for debugging
    $sql = "UPDATE `order_manager` SET `Full_Name` = '$name', `Phone_No` = '$phone', `Address` = '$adress', `Pay_Mode` = '$mode' WHERE `id` = $id;";
    
    // Debugging line to print the SQL query
    echo $sql;

    $result = mysqli_query($con, $sql);
    if ($result) {
        echo "updated";
        header("location:user.php");
        exit();
    } else {
        // Show the MySQL error
        echo "sorry not updated. Error: " . mysqli_error($con);
    }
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
    <label for="name">Your Name</label>
    <input name="name" type="text" value="<?php echo($row['Full_Name']); ?>" class="form-control" placeholder="Your name" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters and spaces only)">
  </div>
  
  <div class="form-group">
    <label for="email">Your Phone no</label>
    <input name="no" value="<?php echo($row['Phone_No']); ?>" type="number" id="email" class="form-control" placeholder="Your email" required>
  </div>
  
  <div class="form-group">
    <label for="message">Your Adress</label>
    <textarea name="add" class="form-control" placeholder="Your message" rows="1" required><?php echo($row['Address']); ?></textarea>
  </div>
  <div class="form-group">
    <label for="message">Your Pay Mode</label>
    <textarea name="mo" class="form-control" placeholder="Your message" rows="1" required><?php echo($row['Pay_Mode']); ?></textarea>
  </div>
  
  <div class="text-center">
    <button type="submit" id="form-submit" name="update" class="btn btn-dark"><i class="fa fa-paper-plane"></i> UPDATE</button>
  </div>
</form>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
