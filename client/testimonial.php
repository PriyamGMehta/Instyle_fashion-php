<?php 
    include_once("conn.php");
    if(!isset($_SESSION['mail']))
    {
        header("location:signin.php");
    }
    if(isset($_REQUEST['btnLogout']))
    {
        session_destroy();
        header("location:signin.php");
    }
?>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <link rel="stylesheet" type="text/css" href="bootstrap\bootstrap.min.css">
        <link rel="stylesheet" type="text/javascript" href="bootstrap\bootstrap.min.js">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://getbootstrap.com/docs/5.2/assets/css/docs.css" rel="stylesheet">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="row d-flex justify-content-evenly align-items-center w-100">
                <div class="col-md-2 col-sm-2 col-lg-2 col-xl-2">
                    <h1 class="mt-3 text-dark px-3"><i><i class="text-danger">IN</i>STYLE</i></h1>
                    <p class="text-dark px-3" width="10px" align="center">Fashion</p>
                </div>
                <div class="col-md-8 col-sm-8 col-lg-8 col-xl-8" align="center">
                    <ul class="nav p-3 mx-4">
                        <li class="nav-item p-3"><a href="home.php" class="nav-link text-dark">Home</a></li>
                        <li class="nav-item p-3"><a href="about.php" class="nav-link text-dark">About Us</a></li>
                        <li class="nav-item dropdown p-3">
                            <a class="nav-link dropdown-toggle text-dark" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="text-decoration: none;">
                              Product Gallery
                            </a>
                            <ul class="dropdown-menu">
                              <li><a class="dropdown-item" href="men.php">Men</a></li>
                              <li><a class="dropdown-item" href="women.php">Women</a></li>
                              <li><a class="dropdown-item" href="kids.php">Kids</a></li>
                            </ul>
                          </li>
                        <li class="nav-item p-3"><a href="testimonial.php" class="nav-link text-dark">Testimonial</a></li>
                        <li class="nav-item p-3"><a href="contact.php" class="nav-link text-dark">Contact Us</a></li>
                        <li class="nav-item p-3"><a href="orders.php" class="nav-link"><img src="images\cart1.png" height="30px"></a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <form method="post" align=center class="pt-3">
                        <input type="submit" style="width:100px" class="btn btn-outline-dark form-control" name="btnLogout" value="Logout">
                    </form>
                </div>
            </div>
        </nav>
        <div class="container">
            <div class="row pt-4">
                <h1 align="center">Testimonial</h1>
            </div>
            <div class="row my-4">
                <div class="col-md-4">
                    <img src="images\testi1.jpg" height="250px" width="100%" alt="">
                    <h2 class="mt-3">Gavin Casalegno</h2>
                    <div class="my-3">
                        <p align="justify">
                            <i><i class="text-danger">IN</i>STYLE</i> is a very good shopping app and I don't think someone hesitate to use this app because <i><i class="text-danger">IN</i>STYLE</i> sells good products and good quality things which are useful in our daily life. And at some products you may get discounts and free delivery and the delivery did not takes to many days to receive because, I ordered to many things from <i><i class="text-danger">IN</i>STYLE</i>, and I believe that <i><i class="text-danger">IN</i>STYLE</i> will never froad there customers.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <img src="images\testi2.jpg" height="250px" width="100%" alt="">
                    <h2 class="mt-3">Nicole Wallace</h2>
                    <div class="my-3">
                        <p align="justify">I really like the dresses from the <i><i class="text-danger">IN</i>STYLE</i>. Nice design, feminine color, soft and comfortable material.<br>In addition, at an affordable price I can get a dress with good quality like this. <i><i class="text-danger">IN</i>STYLE</i>, thank you</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <img src="images\testi3.jpg" height="250px" width="100%" alt="">
                    <h2 class="mt-3">Christopher Briney</h2>
                    <div class="my-3">
                        <p align="justify">
                            <i><i class="text-danger">IN</i>STYLE</i> is a colossal online marketplace that has become synonymous with convenience and variety. As one of the world's largest e-commerce platforms, it offers a vast selection of products, ranging from electronics and clothing to books and household items. This review aims to capture the essence of <i><i class="text-danger">IN</i>STYLE</i>'s strengths and areas that could be improved upon.</p>
                    </div>
                </div>
            </div>
        </div>
        <footer class="footer">
            <div class="row m-3 p-3" style="background-color: #EADDCA">
                <div class="col-md-2">
                    <h2>Your Account</h2>
                    Personal Info <br>
                    <a href="orders.php" class="text-dark" style="text-decoration:none">Orders</a> <br>
                    My Cart <br>
                </div>
                <div class="col-md-2">
                    <h2>Links</h2>
                        <a href="about.php" class="text-dark" style="text-decoration:none">About Us</a> <br>
                        <a href="contact.php" class="text-dark" style="text-decoration:none">Contact Us</a> <br>
                        Blogs and News <br>
                </div>
                <div class="col-md-2">
                    <h2>Follow Us</h2>
                        <a href="https://www.facebook.com/campaign/landing.php?campaign_id=14884913640&extra_1=s%7Cc%7C550525804791%7Cb%7Cfacebook%7C&placement=&creative=550525804791&keyword=facebook&partner_id=googlesem&extra_2=campaignid%3D14884913640%26adgroupid%3D128696220912%26matchtype%3Db%26network%3Dg%26source%3Dnotmobile%26search_or_content%3Ds%26device%3Dc%26devicemodel%3D%26adposition%3D%26target%3D%26targetid%3Dkwd-592856129%26loc_physical_ms%3D9062203%26loc_interest_ms%3D%26feeditemid%3D%26param1%3D%26param2%3D&gad_source=1&gclid=EAIaIQobChMIvfzOsp3CiAMVMVVIAB1IPQTtEAAYASAAEgLD3fD_BwE" class="text-dark" style="text-decoration:none">Facebook</a> <br>
                        <a href="https://www.instagram.com/" class="text-dark" style="text-decoration:none">Instagram</a> <br>
                        <a href="https://www.youtube.com/" class="text-dark" style="text-decoration:none">YouTube</a> <br>
                </div>
                <div class="col-md-2">
                    <h2>We Accept</h2>
                    <img src="images\paypal2.jpg" height="20px" alt="">
                    <img src="images\applepay.jpg" height="20px" alt="">
                    <img src="images\maestro.jpg" height="20px" alt="">
                    <img src="images\gpay.jpg" height="20px" alt="">
                    <img src="images\visa.jpg" class="mt-2" height="20px" alt="">
                    <img src="images\paytm.jpg" class="mt-2" height="20px" alt="">
                </div>
                <div class="col-md-2">
                    <h2>Help</h2>
                        FAQ <br>
                        Support <br>
                        Knowledge Base <br>
                </div>
                <div class="col-md-2">
                    <h2>Our Company</h2>
                        Privacy Policy <br>
                        Delivery Info <br>
                        Refund Policy <br>
                        Terms of Services <br>
                </div>
                <h1 align="center" class="pt-4">INSTYLE FASHION</h1>
                <h5 align="center">Email: instyle@thefashionstore.com &nbsp; &nbsp; &nbsp; &nbsp; Tel. +91 9898000099</h5>
            </div>
        </footer>
    </body>
</html>
