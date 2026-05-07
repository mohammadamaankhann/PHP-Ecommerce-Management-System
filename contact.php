<?php
include('header_new.php');

$showalert = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($con, $_POST["name"]);
    $email = mysqli_real_escape_string($con, $_POST["email"]);
    $message = mysqli_real_escape_string($con, $_POST["message"]);
    
    $sql = "INSERT INTO `infoform` (`name`, `email`, `message`) VALUES ('$name', '$email', '$message')";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $showalert = true;
    } else {
        die("Error: " . mysqli_error($con));
    }
}
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <img src="11.png" class="image-fluid jimage" alt="">
        </div>
    </div>
</div>

<div class="contact-us">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div id="map">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14477.542584208597!2d67.03869790865447!3d24.88482393515103!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb33e9337a70417%3A0xc8dc8be3aba5a9a7!2sLiberty%20Books%20DMTR!5e0!3m2!1sen!2s!4v1727512963022!5m2!1sen!2s" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="section-heading">
                    <h2>Say Hello. Don't Be Shy!</h2>
                    <span style="color: rgb(248, 12, 71);">Write your details</span>
                    <?php
                    if ($showalert) {
                        echo '
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <strong>Successfully sent!</strong> Thank you for contacting us.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>';
                    }
                    ?>
                </div>
                <form id="contact" action="contact.php" method="post">
                    <div class="row">
                        <div class="col-lg-6">
                            <fieldset>
                                <input name="name" type="text" id="name" placeholder="Your name" required pattern="[A-Za-z\s]+" title="Please enter a valid name (letters and spaces only)">
                            </fieldset>
                        </div>
                        <div class="col-lg-6">
                            <fieldset>
                                <input name="email" type="email" id="email" placeholder="Your email" required>
                            </fieldset>
                        </div>
                        <div class="col-lg-12">
                            <fieldset>
                                <textarea name="message" rows="6" id="message" placeholder="Your message" required minlength="10" maxlength="500" title="Message should be between 10 and 500 characters"></textarea>
                            </fieldset>
                        </div>
                        <div class="col-lg-12">
                            <fieldset>
                                <button type="submit" id="form-submit" class="main-dark-button"><i class="fa fa-paper-plane"></i> Send</button>
                            </fieldset>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('contact').addEventListener('submit', function(event) {
    var name = document.getElementById('name').value;
    var email = document.getElementById('email').value;
    var message = document.getElementById('message').value;
    var errors = [];

    if (!/^[A-Za-z\s]+$/.test(name)) {
        errors.push("Name must contain only letters and spaces.");
    }
    if (!/\S+@\S+\.\S+/.test(email)) {
        errors.push("Please enter a valid email address.");
    }
    if (message.length < 10 || message.length > 500) {
        errors.push("Message should be between 10 and 500 characters.");
    }

    if (errors.length > 0) {
        alert(errors.join("\n"));
        event.preventDefault();
    }
});
</script>

<?php
include('footer_new.php');
?>
