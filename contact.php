<?php 
include("config.php");
$error = "";
$msg = "";

if (isset($_POST['send'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];
    
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($subject) && !empty($message)) {
        $sql = "INSERT INTO contact (name, email, phone, subject, message) VALUES ('$name', '$email', '$phone', '$subject', '$message')";
        $result = mysqli_query($con, $sql);
        if ($result) {
            $msg = "<p class='alert alert-success'>Message Sent Successfully!</p>";
        } else {
            $error = "<p class='alert alert-warning'>Message could not be sent. Please try again later.</p>";
        }
    } else {
        $error = "<p class='alert alert-warning'>Please fill in all required fields.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<link rel="shortcut icon" href="images/favicon.ico">

<!-- Fonts -->
<link href="https://fonts.googleapis.com/css?family=Muli:400,400i,500,600,700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Comfortaa:400,700" rel="stylesheet">

<!-- CSS -->
<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="css/layerslider.css">
<link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">

<title>Contact Us | Real Estate Portal</title>
</head>
<body>
<div id="page-wrapper">
    <div class="row">
        <?php include("include/header.php");?>

        <!-- Contact Section -->
        <div class="full-row">
            <div class="container">
                <div class="row">
                    <!-- Contact Info -->
                    <div class="col-lg-4 mb-5 bg-secondary rounded p-4">
                        <div class="contact-info text-white">
                            <h3 class="mb-4 mt-2 text-white">Contact Information</h3>
                            <ul class="list-unstyled">
                                <li class="d-flex mb-4">
                                    <i class="fas fa-map-marker-alt text-white mr-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-1">Office Address</h5>
                                        <span>Real Estate Pvt. Ltd.</span><br>
                                        <span>Haldwani,Uttarakhand,2361148</span>
                                    </div>
                                </li>
                                <li class="d-flex mb-4">
                                    <i class="fas fa-phone-alt text-white mr-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-1">Call Us</h5>
                                        <span>+91 98765 43210</span><br>
                                        <span>+91 91234 56789</span>
                                    </div>
                                </li>
                                <li class="d-flex mb-4">
                                    <i class="fas fa-envelope text-white mr-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-1">Email</h5>
                                        <span>support@realestate.com</span><br>
                                        <span>info@realestate.com</span>
                                    </div>
                                </li>
                                <li class="d-flex mb-4">
                                    <i class="fas fa-clock text-white mr-3 mt-1"></i>
                                    <div>
                                        <h5 class="text-white mb-1">Working Hours</h5>
                                        <span>Mon – Sat : 9:00 AM – 7:00 PM</span><br>
                                        <span>Sunday : Closed</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Contact Form -->
                    <div class="col-lg-1"></div>
                    <div class="col-md-12 col-lg-7">
                        <h2 class="text-secondary double-down-line text-center mb-5">Get in Touch</h2>
                        <?php echo $msg; ?><?php echo $error; ?>
                        <form class="w-100" action="#" method="post">
                            <div class="row mb-4">
                                <div class="form-group col-lg-6">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name*" required>
                                </div>
                                <div class="form-group col-lg-6">
                                    <input type="email" name="email" class="form-control" placeholder="Email Address*" required>
                                </div>
                                <div class="form-group col-lg-6">
                                    <input type="text" name="phone" class="form-control" placeholder="Phone Number*" maxlength="10" required>
                                </div>
                                <div class="form-group col-lg-6">
                                    <input type="text" name="subject" class="form-control" placeholder="Subject*" required>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <textarea name="message" class="form-control" rows="5" placeholder="Type your message here..." required></textarea>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" name="send" class="btn btn-success px-4 py-2">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Google Map -->
        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3770.00434491152!2d72.87765567467404!3d19.103664552990606!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c90a7df1f4c7%3A0xe8e14661e6da85b3!2sMumbai%20International%20Airport!5e0!3m2!1sen!2sin!4v1730458568764!5m2!1sen!2sin" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>

        <!-- Footer -->
        <?php include("include/footer.php");?>
        <a href="#" class="bg-secondary text-white hover-text-secondary" id="scroll"><i class="fas fa-angle-up"></i></a> 
    </div>
</div>

<!-- JS -->
<script src="js/jquery.min.js"></script> 
<script src="js/greensock.js"></script> 
<script src="js/layerslider.transitions.js"></script> 
<script src="js/layerslider.kreaturamedia.jquery.js"></script> 
<script src="js/popper.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/owl.carousel.min.js"></script> 
<script src="js/wow.js"></script> 
<script src="js/custom.js"></script>  
</body>
</html>
