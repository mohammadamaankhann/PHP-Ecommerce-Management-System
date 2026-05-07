
<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";
$con = mysqli_connect($server, $username, $password, $database);

// Check connection
if ($con) {
    echo "";  // Connection successful
} else {
    die("Sorry, failed to connect: " . mysqli_connect_error());
}

// Initialize $name to avoid undefined variable error
$name = "";

// Fetch record if 'id' is set in the URL
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "SELECT * FROM `jewellery` WHERE id='$id'";
    $result = mysqli_query($con, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $name = $row["name"];  // Fetch the name
    } else {
        echo "Sorry, no record found.";
    }
}

// Handle form submission for updating the name
if (isset($_POST["update"])) {
    $name = $_POST["name"];
    
    // Correct SQL syntax for the update query
    $sql = "UPDATE `jewellery` SET `name` = '$name' WHERE `id` = $id";
    
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "Updated successfully";
        header("Location:show_category_cosmetic.php");  // Redirect after successful update
        exit();
    } else {
        echo "Sorry, not updated";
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
    border
  }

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
    <h1 class="text:center;">Edit Form</h1>
  <div class="form-group">
    <label for="name">Your Cosmetic Product Name Name</label>
    <input name="name" type="text" value="<?php echo($row['name']); ?>" class="form-control" placeholder="Your name" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters and spaces only)">
  </div>
  
  
  
  <div class="text-center">
    <button type="submit" id="form-submit" name="update" class="btn btn-dark"><i class="fa fa-paper-plane"></i> UPDATE</button>
  </div>
</form>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
