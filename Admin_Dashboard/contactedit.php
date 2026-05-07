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
$sql = "SELECT * FROM `infoform` WHERE id='$id'";

$result=mysqli_query($con,$sql);
if(mysqli_num_rows($result)==1) {
    $row=mysqli_fetch_array($result);
    $name= $row["name"];
    $email= $row["email"];
    $message= $row["message"];
}else{
    echo"sorry"; 
}

if(isset($_POST["update"])) {
    $name= $_POST["name"];
    $email= $_POST["email"];
    $message= $_POST["message"];
    $sql = "UPDATE `infoform` SET `name` = '$name', `email` = '$email', `message` = '$message' WHERE `infoform`.`id` = $id;";


$result=mysqli_query($con, $sql);
if($result){
    echo "updated";
    header("location:contact_form.php");
    exit();
}else{
    echo "sorry not updated";
}
}}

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
    <input name="name" type="text" value="<?php echo($row['name']); ?>" class="form-control" placeholder="Your name" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters and spaces only)">
  </div>
  
  <div class="form-group">
    <label for="email">Your Email</label>
    <input name="email" value="<?php echo($row['email']); ?>" type="email" id="email" class="form-control" placeholder="Your email" required>
  </div>
  
  <div class="form-group">
    <label for="message">Your Message</label>
    <textarea name="message" class="form-control" placeholder="Your message" rows="5" required><?php echo($row['message']); ?></textarea>
  </div>
  
  <div class="text-center">
    <button type="submit" id="form-submit" name="update" class="btn btn-dark"><i class="fa fa-paper-plane"></i> UPDATE</button>
  </div>
</form>

<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
