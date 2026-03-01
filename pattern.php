<?php
// Download PDF
if(isset($_POST['get-pattern'])) {
    $pattern = $_POST['patterns']; // PDF filename
    $file = "pdf/" . $pattern;

    if(file_exists($file)) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="'.basename($file).'"');
        readfile($file);
        exit;
    } else {
        echo "<script>alert('File not found!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Blog Patterns</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

    <section id="header">
        <a href=""><img src="img/logo.png" class="logo" alt=""></a>


        <div>
        <ul id="navbar">
            <li><a href="index.php">Home</a></li>
            <li><a href="shop.php">Shop</a></li>
            <li><a  class="active" href="pattern.php">pattern</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="contact.php">Contact</a></li>
             <li id="lg-bag">
                    <a href="cart.php" class="cart-link">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span id="cart-count">0</span>
                    </a>
                </li>
            <a href="#" id="close"><i class="fa-solid fa-xmark"></i></a>
        </ul>
        </div>

        <div id="mobile">
            <a href="cart.php"><i class="fa-solid fa-bag-shopping"></i></a>
            <i id="bar" class="fas fa-outdent"></i>
        </div>
    </section>

    <section id="page-header" class="blog-header">
        <h2>#readmore</h2>
        <p>Read all case studies about</p>
    </section>

    <section id="blog">
            <div class="blog-box">
        <div class="blog-img">
            <img src="img/blog/b1.png" alt="">
        </div>
        <div class="blog-details">
            <h4>Floral Crochet Summer Bag</h4>
            <p>A beautiful handmade crochet bag designed for comfort and elegance.</p>
          <button type="button" class="buy-btn" data-pattern="bird-pattern.pdf">Buy Pattern</button>

        </div>
        <h1>13/01</h1>
            </div>

            <div class="blog-box">
        <div class="blog-img">
            <img src="img/blog/b2.png" alt="">
        </div>
        <div class="blog-details">
            <h4>The lily bag</h4>
            <p>A beautiful handmade crochet bag designed for comfort and elegance.</p>        
            <button type="button" class="buy-btn" data-pattern="hoodie-pattern.pdf" data-title="The Cotton-Jersey Zip-Up Hoodie">Buy Pattern</button>
        </div>
        <h1>13/01</h1>
            </div>

            <div class="blog-box">
        <div class="blog-img">
            <img src="img/blog/b3.png" alt="">
        </div>
        <div class="blog-details">
            <h4>Modern Crochet Shoulder Bag</h4>
            <p>A beautiful handmade crochet bag designed for comfort and elegance.</p>
          <button type="button" class="buy-btn" data-pattern="bird-pattern.pdf">Buy Pattern</button>
        </div>
        <h1>13/01</h1>
            </div>

            <div class="blog-box">
        <div class="blog-img">
            <img src="img/blog/b4.png" alt="">
        </div>
        <div class="blog-details">
            <h4>Mini Crochet Bag</h4>
            <p>A beautiful handmade crochet bag designed for comfort and elegance.</p>
          <button type="button" class="buy-btn" data-pattern="bird-pattern.pdf">Buy Pattern</button>
        </div>
        <h1>13/01</h1>
            </div>

            <div class="blog-box">
        <div class="blog-img">
            <img src="img/blog/b5.png" alt="">
        </div>
        <div class="blog-details">
            <h4>Easy Crochet Baby Blanket Pattern</h4>
            <p>A beautiful handmade crochet bag designed for comfort and elegance.</p>
          <button type="button" class="buy-btn" data-pattern="bird-pattern.pdf">Buy Pattern</button>
        </div>
        <h1>13/01</h1>
            </div>

            <div class="blog-box">
        <div class="blog-img">
            <img src="img/blog/b6.png" alt="">
        </div>
        <div class="blog-details">
            <h4>Easy Crochet Bag Pattern</h4>
            <p>A beautiful handmade crochet bag designed for comfort and elegance.</p>
          <button type="button" class="buy-btn" data-pattern="bird-pattern.pdf">Buy Pattern</button>
        </div>
        <h1>13/01</h1>
            </div>

    </section>


<!-- Signup Modal -->
<div id="signupModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2 id="modal-title">Signup to get the pattern</h2>
        <form method="post" id="signup-form">
            <input type="hidden" id="pattern-file" name="pattern" value="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <!-- <button type="submit" class="buy-btn" name="get-pattern">Get Pattern</button> -->
             <button type="submit" name="get-pattern" data-pattern="bird-pattern.pdf">Buy Pattern</button>
        </form>
        <p>After submitting, your PDF will download instantly.</p>
    </div>
</div>
    <section id="pagination" class="section-p1">
        <a href="#">1</a>
        <a href="#">2</a>
        <a href="#">-><i class="fa-solid fa-arrow-right"></i></a>

    </section>

    <section id="newsletter" class="section-p1 section-m1">
        <div class="newstext">
            <h4>Sign Up For Newsletters</h4>
            <p>Get E-mail updates about our latest shop and <span>special offers</span>.</p>
        </div>
        <div class="form">
            <input type="text" placeholder="Your email address">
            <button class="normal">Sign Up</button>
        </div>
    </section>

    <footer class="section-p1">
        <div class="col">
            <img class="logo" src="img/logo.png" alt="">
            <h4>Contact</h4>
            <p><strong>Address:</strong> 562 Wellington Road, Street 32, San Francisco</p>
            <p><strong>Phone:</strong>+01 2222 365 /(+91) 01 2345 6789</p>
            <p><strong>Hours:</strong>10:00 - 18:00, Mon - Sat</p>
            <div class="follow">
                <h4>Follow Us</h4>
                <div class="icon">
                    <i class="fab fa-facebook-f"></i>
                    <i class="fab fa-twitter"></i>
                    <i class="fab fa-instagram"></i>
                    <i class="fa-brands fa-pinterest-p"></i>
                    <i class="fab fa-youtube"></i>
                </div>
            </div>
        </div>

        <div class="col">
            <h4>About</h4>
            <a href="#">About us</a>
            <a href="#">Delivery Information</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Terms & Conditions</a>
            <a href="#">Contact Us</a>
        </div>
        <div class="col">
            <h4>My Account</h4>
            <a href="#">Sign In</a>
            <a href="#">View Cart</a>
            <a href="#">My Wishlist</a>
            <a href="#">Track My Order</a>
            <a href="#">Help</a>
        </div>

        <div class="col install">
            <h4>Install App</h4>
            <p>From App Store or Google Play</p>
            <div class="row">
                <img src="img/pay/app.jpg" alt="">
                <img src="img/pay/play.jpg" alt="">
                <p>Secured Payment Gateways</p>
                <img src="img/pay/pay.png" alt="">
            </div>
        </div>

        <div class="copyright">
            <p>© 2024, HTML CSS Ecommerce Website</p>
        </div>
    </footer>

<script src="main.js"></script>
</body>
</html>