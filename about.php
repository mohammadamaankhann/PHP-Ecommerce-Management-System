<?php
include('header_new.php');

// Check if the user is not logged in
if (!isset($_SESSION['userid']) && !isset($_SESSION['admin_name'])) {
    echo "<script>window.location.href='Admin_Dashboard/login.php';</script>";
    exit();
}
?>

    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 col-md-12">
                <img src="12.png" class="image-fluid jimage" alt="">
            </div>
        </div>
    </div>

    <!-- ***** About Area Starts ***** -->
    <div class="about-us">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="left-image">
                        <img src="assets/images/about-left-image.jpg" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="right-content">
                        <h4>About Us &amp;</h4><h4 style="color: rgb(248, 12, 71);"> Our Skills </h4>
                        <span style="color: black;">At Address Book</span>
                        <div class="quote">
                            <i class="fa fa-quote-left"></i><p> we specialize in bringing you the finest in cosmetics and jewelry. Our goal is to enhance your beauty and style with a curated selection of premium products. We are passionate about quality and committed to providing an exceptional shopping experience.</p>
                        </div>
                        <p style="color: rgb(248, 12, 71);">Our collection includes top-notch cosmetics and elegant jewelry designed to meet diverse preferences. Whether you are looking for the perfect beauty product or a unique jewelry piece, we ensure that every item meets our high standards.</p>
                        <ul>
                            <li><a href="https://www.facebook.com" target="_blank"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="https://twitter.com" target="_blank"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="https://www.linkedin.com" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                            <li><a href="https://www.behance.net" target="_blank"><i class="fa fa-behance"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** About Area Ends ***** -->

    

    <!-- ***** Services Area Starts ***** -->
    <section class="our-services">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="section-heading">
                        <h2>Our Category</h2>
                        <span style="color: rgb(248, 12, 71);">Beauty and Jewelry Redefined</span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="service-item">
                        <h4>Jewelery</h4>
                        <p style="color: rgb(248, 12, 71);">Elegant and unique handcrafted jewelry pieces that enhance <br> your style.</p>
                        <img src="https://images.pexels.com/photos/1616096/pexels-photo-1616096.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Image 1" width="300" height="400px">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="service-item">
                        <h4>Cosmetics</h4>
                        <p style="color: rgb(248, 12, 71);">Premium cosmetic products designed for all skin types, perfect for enhancing your beauty.</p>
                        <img src="https://images.pexels.com/photos/12998410/pexels-photo-12998410.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Sample Image" width="300" height="400px">
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="service-item">
                        <h4>Accessories</h4>
                        <p style="color: rgb(248, 12, 71);">Trendy accessories that complement any outfit, adding the perfect finishing touch.</p>
                        <img src="https://images.pexels.com/photos/1162519/pexels-photo-1162519.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Image " width="300" height="400px">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Services Area Ends ***** -->

    <!-- ***** Subscribe Area Starts ***** -->
    <div class="subscribe">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="section-heading">
                        <h2>Fashion Cosmetic & </h2>
                        <h2 style="color: rgb(248, 12, 71);">Jewelry Website Features</h2>
                        <span style="color: black;">💄 <strong>Wide Range of Cosmetics:</strong> Lipstick, foundation, mascara, aur bohot kuch!</span><br>
                        <span style="color: black;">👗 <strong>Latest Fashion Trends:</strong> Har season ke naye aur trendy kapde.</span><br>
                        <span style="color: black;">💍 <strong>Exclusive Jewelry Collection:</strong> Elegant rings, necklaces, earrings, aur bracelets.</span><br>
                        <span style="color: black;">✨ <strong>Premium Quality Products:</strong> Har product ki quality par khas dhyan.</span><br>
                        <span style="color: black;">🚚 <strong>Fast & Reliable Delivery:</strong> Jaldi aur mehfooz delivery service.</span><br>
                        <span style="color: black;">💸 <strong>Affordable Pricing:</strong> High-quality products ko affordable prices par.</span><br>
                        <span style="color: black;">🌟 <strong>Customer Satisfaction Guaranteed:</strong> Aap ki khushi aur satisfaction hamari pehli priority.</span><br>
                        <span style="color: black;">🔒 <strong>Secure Payment Options:</strong> Trusted aur secure payment methods.</span><br>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row">
                        <div class="col-6">
                            <ul>
                                <li>Store Location:<br><span>Sunny Isles Beach, FL 33160, United States</span></li>
                                <li>Phone:<br><span>+1 93558682</span></li>
                                <li>Office Location:<br><span>North Miami Beach</span></li>
                            </ul>
                        </div>
                        <div class="col-6">
                            <ul>
                                <li>Work Hours:<br><span>07:30 AM - 9:30 PM Daily</span></li>
                                <li>Email:<br><span>Addressbook@gmail.com</span></li>
                                <li>Social Media:<br>
                                    <span>
                                        <a href="https://www.facebook.com" target="_blank">Facebook</a>,
                                        <a href="https://www.instagram.com" target="_blank">Instagram</a>,
                                        <a href="https://www.behance.net" target="_blank">Behance</a>,
                                        <a href="https://www.linkedin.com" target="_blank">LinkedIn</a>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Subscribe Area Ends ***** -->

<?php
include('footer_new.php');
?>

  </body>

</html>
