<?php
ob_start();
ob_clean();
session_start();
extract($_REQUEST);
$Date = date('Y-m-d h:i:s', time());

if (isset($_POST['Submit'])) {
 
    $messages = '
    <table width="683" border="0" align="left" style="font-family:Verdana,Arial,Helvetica,sans-serif;font-size:12px">
        <tbody>
            <tr>
                <td width="677">
                    <table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
                        <tbody>
                            <tr>
                                <td height="40">&nbsp;</td>
                                <td colspan="2" align="left" style="font-size:22px; font-weight:bold; color:#b68d57;">
                                    <strong>VC Green</strong>
                                </td>
                            </tr>
                            <tr>
                                <td height="40">&nbsp;</td>
                                <td colspan="2" align="left" style="color:#f57900;font-size:16px;font-weight:bold">
                                    <strong>Website Enquiry Details From ' . $name . '</strong>
                                </td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>Name</strong></td>
                                <td width="70%">' . $name . '</td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>Email Address</strong></td>
                                <td width="70%">' . $email . '</td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>Phone Number</strong></td>
                                <td width="70%">' . $mobile_number . '</td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>Required Megawatt</strong></td>
                                <td width="70%">' . $megawatt . '</td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>Project Type</strong></td>
                                <td width="70%">' . $pro_type . '</td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>Message</strong></td>
                                <td width="70%">' . $message . '</td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>City</strong></td>
                                <td width="70%">' . $city . '</td>
                            </tr>
                            <tr>
                                <td width="5%" height="25">&nbsp;</td>
                                <td width="25%" style="font-size:12px; font-weight:bold;"><strong>State</strong></td>
                                <td width="70%">' . $state . '</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table width="680" border="0" align="left" cellpadding="0" cellspacing="0">
                        <tbody>
                            <tr>
                                <td height="40">&nbsp;</td>
                                <td>Warm Regards,</td>
                                <td>&nbsp;</td>
                            </tr>
                            <tr>
                                <td height="40">&nbsp;&nbsp;</td>
                                <td><a href="index.php" target="_blank" style="color: #f57900;"><strong>VC Green</strong></a></td>
                                <td>&nbsp;</td>
                            </tr>
                        </tbody>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>';

    $subject = "Website Enquiry Details From " . $name;
    $to = "sujithmistsolutions@gmail.com";

    // Additional headers
    $headers = 'MIME-Version: 1.0' . "\r\n";
    $headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
    $headers .= 'Sender: <webenquiry@vcgreen.in>' . "\r\n";
    $headers .= 'From: ' . $name . ' <webenquiry@vcgreen.in>' . "\r\n";
    $headers .= 'Reply-To: ' . $name . ' <' . $email . '>' . "\r\n";

    $res1 = mail($to, $subject, $messages, $headers, '-fnowebenquiry@vcgreen.in');

    if ($res1) {
        $msg = "Thanks for your enquiry and our team will get back to you shortly!!!";


$Whatsapp_final ='*Website Enquiry Details From :*'. urlencode("\n").'*Name :'.$name.'*'.urlencode("\n").'*Email  :'.$email.'*'.urlencode("\n").'*Phone Number :'.$mobile_number.'*'.urlencode("\n").'*Required Megawatt :'.$megawatt.'*'.urlencode("\n").'*Project Type :'.$pro_type.'*'.urlencode("\n").'*Message :'.$message.'*'.urlencode("\n").'*City :'.$city.'*'.urlencode("\n").'*State :'.$state.'*';
 header('location:https://api.whatsapp.com/send?phone=919842313636&text='.$Whatsapp_final);

        //echo ("<SCRIPT LANGUAGE='JavaScript'> window.alert('$msg'); window.location.href='solar-projects-schools-colleges-hospitals.php'; </SCRIPT>");
    }
}

//echo $messages;
?>


<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="UTF-8">
<title>Solar Projects for Schools | Colleges | Hospitals | Foundry</title>
<meta name="keywords" content="Solar projects for schools, Solar projects for colleges, Solar projects for industries, Solar projects for foundry, Solar projects for hospitals, Solar projects for engineering, Solar projects for manufacturing industries">
<meta name="description" content="Solar Projects for Schools | Colleges | Hospitals | Foundry - VC Green Energy provides solar for industries, solar for commercial purpose, solar for office, solar for apartments, solar for schools and colleges.">
<meta name="revisit after" content="8 days">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="Googlebot" content="all, index, follow">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link rel="canonical" href="http://vcgreen.in/solar-projects-schools-colleges-hospitals.php">
<meta http-equiv="Cache-control" content="Public">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="VC Green Energy Private Limited">
<link rel="alternate" hreflang="en">

<meta http-equiv="X-UA-Compatible" content="IE=edge">

<!-- master stylesheet -->
<link rel="stylesheet" href="css/style.css">
<!-- Responsive stylesheet -->
<link rel="stylesheet" href="css/responsive.css">
<!-- Favicon -->
<link rel="shortcut icon" href="images/our/favicon.jpg" type="image/x-icon">


<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-KCNJYPQRDZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-KCNJYPQRDZ');
</script> 


</head>

<body>
<div class="boxed_wrapper">


<?php include"header.php" ?>        

<section class="breadcrumb-area bd-ar" style=" background: url(images/webimages/banner/solar-projects-schools-colleges-hospitals.jpg)">
<div class="container">
<div class="row">
<div class="col-xl-12">
<div class="inner-content clearfix">
<div class="title fnt-25-line-2 float-left">
<h1 class="h1-ab-us fnt-fam wow fadeInLeft text-trans" data-wow-duration="3000ms">Solar Projects</h1>
</div>
<div class="breadcrumb-menu float-right">
<ul class="clearfix">

</ul>    
</div>
</div>
</div>
</div>
</div>
</section>
<!--Start breadcrumb area-->     

<!--End breadcrumb area-->

<!--Start Contact Details Area-->


<!--Start contact form area-->
<section class="contact-info-area con-fo">
<div class="container">
    <h2 class="text-center mb-5">VC Green Energy Pvt Ltd</h2>
<div class="row">

<div class="col-xl-9 col-lg-9 col-md-9 col-sm-12 mg-9">
<div class="contact-form con-for nxt-frm txt-for pla-set">
<div class="inner">

<form id="contact-form" name="contact_form" class="default-form " action="#" method="post">
<div class="row">
<div class="col-md-6">
<div class="input-box">
<input type="text" onkeypress="return testInput(event)" name="name" value="" placeholder="Name / Company" required="">
</div>
</div>
<div class="col-md-6">
<div class="input-box"> 
<input type="text" name="megawatt" value="" placeholder="Required Megawatt" required="">
</div>    
</div>  
</div>
<div class="row">
<div class="col-md-6">
<div class="input-box"> 
<input type="text" oninput="this.value=this.value.replace(/[^0-9]/g,'');" pattern=".{10,10}" maxlength="10" name="mobile_number" value="" placeholder="Phone" required="">
</div>    
</div>  

<div class="col-md-6 rd-md">
<label class="p-col-ch fon">Project Type</label>
<div class="input-box p-col-ch required">    
<input type="radio" name="pro_type" value="Roof Top" class="ma-rd" required="">  <label class="ma-r">Roof Top</label> 
<input type="radio" name="pro_type" value="Ground Mount" class="ma-rd" required=""> <label> Ground Mount</label>
</div>   
</div>
</div>
<div class="row">
<div class="col-md-6">
<div class="input-box"> 
<input type="email" name="email" value="" placeholder="Email Address" required="">
</div>    
</div> 
<div class="col-md-12">
<div class="input-box">    
<textarea name="message" placeholder="Your Message..." required=""></textarea>
</div>   
</div>
</div>
<div class="row">
<div class="col-md-6">
<div class="input-box"> 
<input type="text" name="city" value="" placeholder="City" required="">
</div>    
</div> 
<div class="col-md-6">
<div class="input-box"> 
<input type="text" name="state" value="" placeholder="State" required="">
</div>
</div>
<div class="row rd-md">
<div class="col-md-12">
<div class="button-box">
<input id="form_botcheck" name="form_botcheck" class="form-control" type="hidden" value="">
<button class="btn-three"  name="Submit" type="submit" data-loading-text="Please wait..."  aria-label="button">Send Your Message<span class="icon-null"></span></button>
</div>     
</div>
</div>
</form>
</div>
</div>
</div>


</div>
</div>
</section>

<?php include"footer.php" ?>  


</div>  


<script src="js/jquery.js"></script>
<script src="js/wow.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.fancybox.js"></script>
<script src="js/jquery.countTo.js"></script>
<script src="js/appear.js"></script>
<script src="js/owl.js"></script>
<script src="js/validation.js"></script>
<script src="js/jquery.mixitup.min.js"></script>
<script src="js/isotope.js"></script>
<script src="js/jquery.paroller.min.js"></script>
<script src="js/jquery.easing.min.js"></script>
<script src="js/jquery.enllax.min.js"></script>
<script src="http://maps.google.com/maps/api/js?key=AIzaSyB2uu6KHbLc_y7fyAVA4dpqSVM4w9ZnnUw"></script>
<script src="js/gmaps.js"></script>
<script src="js/map-helper.js"></script>
<script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="js/jquery.bootstrap-touchspin.js"></script>

<script src="assets/jquery-ui-1.11.4/jquery-ui.js"></script>
<script src="assets/language-switcher/jquery.polyglot.language.switcher.js"></script>
<script src="assets/timepicker/timePicker.js"></script>
<script src="assets/bootstrap-sl-1.12.1/bootstrap-select.js"></script>                          
<script src="assets/html5lightbox/html5lightbox.js"></script>

<script src="js/custom.js"></script>



<script type="text/javascript">

$(window).scroll(function() {
if ($(this).scrollTop() >= 50) {        
$('#return-to-top').fadeIn(200);    
} else {
$('#return-to-top').fadeOut(200);   
}
});
$('#return-to-top').click(function() {      
$('body,html').animate({
scrollTop : 0                       
}, 500);
});
</script>

<script type="text/javascript">
function testInput(event) {
var value = String.fromCharCode(event.which);
var pattern = new RegExp(/[a-zåäö ]/i);
return pattern.test(value);
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('.contact-form');

    form.addEventListener('submit', function (event) {
        var valid = true;

        // Validate Full Name
        var nameInput = form.querySelector('#name');
        if (!nameInput.value.trim()) {
            valid = false;
            nameInput.placeholder = 'Please enter your full name';
        }

        // Validate Email
        var emailInput = form.querySelector('#email');
        if (!emailInput.value.trim() || !isValidEmail(emailInput.value.trim())) {
            valid = false;
            emailInput.placeholder = 'Please enter a valid email address';
        }

        // Validate Phone Number
        var numberInput = form.querySelector('#number');
        if (!numberInput.value.trim() || numberInput.value.length !== 10) {
            valid = false;
            numberInput.placeholder = 'Please enter a valid 10-digit phone number';
        }

        // Validate Service Selection
        var serviceInput = form.querySelector('#input-form');
        if (serviceInput.value === '') {
            valid = false;
        }

        // Validate Message
        var messageInput = form.querySelector('#message');
        if (!messageInput.value.trim()) {
            valid = false;
            messageInput.placeholder = 'Please enter your message';
        }

        // Prevent form submission if any field is invalid
        if (!valid) {
            event.preventDefault();
        }
    });

    // Helper function to validate email format
    function isValidEmail(email) {
        var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
});



</script>
</body>


</html>