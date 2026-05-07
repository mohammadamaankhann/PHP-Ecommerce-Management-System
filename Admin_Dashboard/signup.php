<?php
$server = "localhost";
$username = "root";
$password = "";
$database = "crudoperation";
       session_start();

$con = mysqli_connect($server, $username, $password, $database);

if(isset($_POST['register'])){
    $name = $_POST['nm'];
    $email = $_POST['em'];
    $pass = $_POST['pw'];

    $check_email_query = "SELECT * FROM `newlogin` WHERE `email` = '$email'";
    $result = mysqli_query($con, $check_email_query);

    if(mysqli_num_rows($result) > 0) {

        echo "<script>alert('This email is already registered. Please use a different email or login.');</script>";
    } else 
    {
        $query = "INSERT INTO `newlogin`(`name`, `email`, `password`) VALUES ('$name','$email','$pass')";
        $val = mysqli_query($con, $query);
        if($val){
            header('Location: login.php');
            exit();
        }
         else {
            echo "<script>alert('Registration failed, please try again.');</script>";
         }
        }
      }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <div class="bgimage">
                    <img src="../login.png" class="img-fluid" alt="">
                </div>
            </div>
            <div class="col-sm-12 col-md-6">
                <form action="" method="POST">
                    <h1>Signup Form!</h1>
                    <div>
                        <label for="">Name</label>
                        <input type="text" class="form-control" name="nm" required>
                    </div>
                    <div>
                        <label for="">Email</label>
                        <input type="email" class="form-control" name="em" required>
                    </div>
                    <div>
                        <label for="">Password</label>
                        <input type="password" class="form-control" name="pw" required>
                    </div>
                    <input type="submit" name="register" value="Register" class="btn btn-primary">
                    <a href="login.php">Already have an account?</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

<style>

.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

form {
    margin-top: 30%;
    margin-left: 20%;
    background-color: #fff;
    padding: 80px;
    width: 420px;
    height: 650px;
    border-radius: 8px;
    border: 2px solid black;
    box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.1);
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

/* Style the heading */
form h1 {
    text-align: center;
    font-size: 44px;
    font-weight: bold;
    color: black;
    margin-bottom: 30px;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    z-index: 1;
}

/* Decorative line under the heading */
form h1::after {
    content: '';
    display: block;
    width: 210px;
    height: 3px;
    background-color: pink;
    margin: 10px auto 20px auto;
    border-radius: 2px;
}

/* Style the input fields */
form .form-control {
    width: 100%;
    border: 1px solid black;
    border-radius: 4px;
    padding: 6px 8px;
    font-size: 13px;
    margin-bottom: 15px;
    transition: all 0.3s ease;
    background-color: #f9f9f9;
}

/* Add hover effect to input fields */
form .form-control:hover {
    background-color: #f1f1f1;
    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
}

/* Style the submit button */
form input[type="submit"] {
    background-color: pink;
    color: black;
    border: none;
    padding: 8px 12px;
    width: 100%;
    border-radius: 4px;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
}

/* Hover effect for submit button */
form input[type="submit"]:hover {
    background-color: black;
    color: pink;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    transform: scale(1.02);
}

/* Style the link */
form a {
    display: block;
    text-align: center;
    color: black;
    text-decoration: none;
    margin-top: 10px;
    font-size: 14px;
    transition: color 0.3s ease;
}

/* Hover effect for the link */
form a:hover {
    color: palevioletred;
}

/* Add some breathing space between form and image */
.col-md-6:first-child {
    margin-bottom: 20px;
}

/* Mobile responsiveness */
@media (max-width: 768px) {
    form {
        width: 90%;
        height: auto;
    }
}

</style>

    
</body>
</html>


