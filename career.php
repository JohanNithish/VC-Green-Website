<?php
$Pagename=basename($_SERVER['PHP_SELF']); 
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
$currentTime = date('Y-m-d H:i:s');


if(isset($_POST['Submit']))
{
   // $insert_register=mysqli_query($conn,"insert into career_registration set name = '$name', email = '$email', phone_number = '$phone_number', role = '$role', uploads = '$file1',status = '$status', created_datetime = '$Date' $img_subqry");
  
    $filename4 = $_FILES['file1']['name'];
    $filesize4 = $_FILES['file1']['size'];

    $ext2 = strtolower(substr(strrchr($filename4, "."), 1));
    $image_size4 = ($filesize4 / 1024);
  
    if($filename4 != '')
    {
    if($ext2 == 'pdf')
    {
 
 $path4 = time().'_'.str_replace(" ","_",$filename4);
      $image_path4 = "adminln/uploads/resume/".$path4;
      $up_path4 = "resume/".$path4;
      copy($_FILES['file1']['tmp_name'],$image_path4);
      chmod($image_path4,0777);
      $img_subqry .= ", uploads = '$up_path4'";


$insert_register=mysqli_query($conn,"insert into career_registration set name = '$name', email = '$email', phone_number = '$phone_number', role = '$role', status = '$status', created_datetime = '$Date' $img_subqry");


    $fname=$_POST['name'];
    $email=$_POST['email'];
    $place=$_POST['place'];
    $phone_number=$_POST['phone_number'];
    
$to=$email;
// Reply to client
$messages= "<table width='500'  border='0' align='left' cellpadding='0' cellspacing='0'>".
     
            "<tr>".
      "<td>".
      "Respected <strong>$fname</strong>,<br> ".
      "Thanks for applying with us.".
       "Our management will review your resume and if it matches with your requirements we will let you know.<br><br>".
      "Warm regards, <br>".
      "www.vcgreen.in <br>".
      
      "</td>".
            "</tr>".
      "</table>";
$subjectto="VC Green Energy Private Limited - Job Application Acknowledgement";

$headers  = 'MIME-Version: 1.0' . "\r\n";
$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
$headers .= 'Sender: <noreply@vcgreen.in>' . "\r\n";
$headers .= 'From: VC Green <noreply@vcgreen.in>' . "\r\n";
$headers .= 'Reply-To: VC Green <info@vcgreen.in>' . "\r\n";
$res1=mail($to, $subjectto, $messages, $headers, '-fnoreply@vcgreen.in');

//appication of job
$toemail="office@vcgreen.in";
$subject= $role." Application from ".$fname;
$from = stripslashes($fname)." <noreply@vcgreen.in>";
$mime_boundary="==Multipart_Boundary_x".md5(mt_rand())."x";
 

 $headers1 = "From: $from\r\n" .
 "MIME-Version: 1.0\r\n" .
 "Content-Type: multipart/mixed;\r\n" .
 " boundary=\"{$mime_boundary}\"";

 //$message= stripslashes($_POST['msg']);

 $message = "This is a multi-part message in MIME format.\n\n" .
 "--{$mime_boundary}\n" .
 "Content-Type: text/html; charset=\"iso-8859-1\"\n" .
 "Content-Transfer-Encoding: 7bit\n\n" .
 $message . "\n";
 

 foreach($_FILES as $userfile){
$tmp_name = $userfile['tmp_name'];
 $type = $userfile['type'];
 $name = $userfile['name'];
 $size = $userfile['size'];
 
 if (file_exists($tmp_name)){

 if(is_uploaded_file($tmp_name)){ 

 $file = fopen($tmp_name,'rb');
 
 $data = fread($file,filesize($tmp_name));

 fclose($file);
 
 $data = chunk_split(base64_encode($data));
 }
 
$message .= nl2br("<b>DESIGNATION</b>    : $role,\r\n ".
      
      "<b>NAME</b>    : $fname,\r\n ".

      "<b>Mobile Number</b>    : $phone_number,\r\n ".
      
      "<b>EMAIL</b>   : $email,\r\n ".
      "<b>City</b>    : $place,\r\n ".
      "\r\n ".
      
      " Warm regards,\r\n ").
      
      "<a href='https://vcgreen.in//'>VC Green Energy Private Limited</a>\n". 
 "--{$mime_boundary}\n" .
 "Content-Type: {$type};\n" .
  " name=\"{$name}\"\n" .
 "Content-Disposition: attachment;\n" .
 " filename=\"{$fileatt_name}\"\n" .
 "Content-Transfer-Encoding: base64\n\n" .
 $data . "\n\n";
 }
 }
    

 $message.="--{$mime_boundary}--\n";

$res2= mail($toemail, $subject, $message, $headers1, '-fnoreply@vcgreen.in');

if($res1 && $res2)
{
  $msg="Thanks for Applying with us. We will reply to you soon.!!!";
  header('location:career.php?msg='.$msg);
  
   
}
else
{
    $errors = "Error Occured.Try Once Again";
 
  // echo "<script>window.top.location.href ='career.php'; window.close();</script>";
}
 
     }else{
      $errors = "Kindly upload resume only in PDF format";
    }
  }
//document upload ends
  
  
}
 //echo $email_message;
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Join Us</title>


	<meta name="viewport" content="width=device-width, initial-scale=1">

    <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1">

<meta name="revisit after" content="8 days">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="Googlebot" content="all, index, follow">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link rel="canonical" href="http://vcgreen.in/solar-energy-companies.php">
<meta http-equiv="Cache-control" content="Public">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="VC Green Energy Private Limited">
<link rel="alternate" hreflang="en">
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/responsive.css">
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
    <style type="text/css">
         .accordion-content-1 p{
            font-size: 15px !important;
            font-weight: 400 !important;
            line-height: 1.8 !important;
            margin-bottom: 5px !important;
            color: #000;
         }
         .accordion-content-1 h1{
            font-size: 25px !important;
            font-weight: 600 !important;
            line-height: 1.8 !important;
            margin-bottom: 10px !important;
            color: #000;
         }
         .accordion-content-1 h2{
            font-size: 25px !important;
            font-weight: 600 !important;
            line-height: 1.8 !important;
            margin-bottom: 10px !important;
            color: #000;
         }
         .accordion-content-1 h3{
            font-size: 25px !important;
            font-weight: 600 !important;
            line-height: 1.8 !important;
            margin-bottom: 10px !important;
            color: #000;
         }
         .accordion-content-1 h4,h5,h6{
            font-size: 20px !important;
            font-weight: 600 !important;
            line-height: 1.8 !important;
            margin-bottom: 10px !important;
            color: #000;
         }
         .accordion-content-1 h5{
            font-size: 20px !important;
            font-weight: 600 !important;
            line-height: 1.8 !important;
            margin-bottom: 10px !important;
            color: #000;
         }
         .accordion-content-1 h6{
            font-size: 20px !important;
            font-weight: 600 !important;
            line-height: 1.8 !important;
            margin-bottom: 10px !important;
            color: #000;
         }
         .accordion-content-1 ul li{
            font-size: 15px !important;
            font-weight: 400 !important;
            line-height: 1.8 !important;
            margin-bottom: 5px;
            color: #000;
            list-style: disc;
         }
      </style>
<body>
<div class="boxed_wrapper">
<?php include"header.php" ?>                 
<section class="breadcrumb-area bd-ar" style="background: url(images/webimages/banner/best-in-segment-solar-pannels.jpg) no-repeat center center;z-index: unset;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="inner-content clearfix">
                    <div class="title fnt-25-line-2 float-left">
                       <h2 class="h1-ab-us wow fadeInLeft" data-wow-duration="3000ms">Join Us</h2>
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
<? if($msg !=''){ ?>
<div class="alert alert-success mt-3" role="alert"><?=$msg; ?></div>

<? } ?>
<? $select_career = mysqli_query($conn,"select * from career_desgination where status=1 order by id desc");
if(mysqli_num_rows($select_career) >> 0){ ?>
<section class="faq-area">
    <div class="container">
        <div class="sec-title text-center">
        
            <div class="title">Join Us</div>
        </div>
        <div class="row">
                     <?
$SNO=0;
    while($row_career=mysqli_fetch_array($select_career))
{ 
$SNO=$SNO+1;
$career_id=$row_career['id'];
$role=$row_career['role'];
$eligibility=$row_career['eligibility'];
$vacancy=$row_career['vacancy'];
$status=$row_career['status'];
$description=$row_career['description'];


$created_datetime=$row_career['created_datetime'];

?>
            <div class="col-xl-12">
                <div class="faq-content-box">
                    <div class="accordion-box">
                        <!--Start single accordion box-->
                        <div class="accordion accordion-block">
                            <div class="accord-btn"><h4><?=$role; ?> : <?=$vacancy; ?> vacancies</h4></div>
                            <div class="accord-content" style="color: #000">
                                <p><?=$description; ?></p>
                                <div class="marg-tp-20">
                                <a href="#" class="btn-set-carr btn-bg-two border-radius-50 marg-tp-10 default-btn-1"   data-toggle="modal"    data-target="#modalContactForm" onClick="getcareer('<?=$role; ?>')" aria-label="Vc green energy form"> Apply Now</a></div>
                            </div>
                        </div>
                    </div>    
                </div>    
            </div>   
            <? } ?>      
        </div>
    </div>
</section>   
 <? } ?>   



<div class="modal fade" id="modalContactForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
  aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header text-center pad-10">
        <h4 class="modal-title w-100 font-weight-bold fnt-16">Position : <span id="role"></span></h4>
        <button type="button" class="close btn-round" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body bg-theme pad-10">
       

  <form action="#" class="contact-form" method="post" enctype="multipart/form-data">
   <div class="row just-center">
      <div class="col-lg-6">
     <div class="form-group marg-btm-10">
      <label class="marg-btm-10 clr-fff fnt-we-600">Your Name <span class="clr-fff">*</span></label>
 <input type="text" name="name" class="form-control form-control-1" required data-error="Please Enter Your Name" placeholder="Enter Full Name" required>
 <input type="hidden" name="role" id="Roles" required>
</div></div>
<div class="col-lg-6">
 <div class="form-group marg-btm-10">
   <label class="marg-btm-10 clr-fff fnt-we-600">Mobile Number<span class="clr-fff">*</span></label>
  <input type="text" name="phone_number" class="form-control form-control-1" required placeholder="Enter Mobile Number" required>
</div></div>
<div class="col-lg-6">
 <div class="form-group marg-btm-10">
   <label class="marg-btm-10 clr-fff fnt-we-600">Enter Email ID <span class="clr-fff">*</span></label>
 <input type="email" name="email" class="form-control form-control-1" required placeholder="Enter Email ID" required>
</div></div>
<div class="col-lg-6">
  <div class="form-group marg-btm-10">
   <label class="marg-btm-10 clr-fff fnt-we-600">Enter City <span class="clr-fff">*</span></label>
 <input type="text" name="place"  class="form-control form-control-1" required placeholder=" City / Area" required>
</div></div>
<div class="col-lg-12">
   <label class="marg-btm-10 clr-fff fnt-we-600">Uploads <span class="clr-fff">*</span></label>
<div class="form-group marg-btm-10">
   <input class="clr-fff" type="file" id="file1"  name="file1" required></div></div>
   
<div class="form-btn text-center">
  <button name="Submit" class="btn-set default-btn-2 btn-bg-two border-radius-50">Submit  <i class="fa fa-arrow-right"></i></button></div>
</div>
</form>


      </div>
    </div>
  </div>
</div>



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

<script src="assets/jquery-ui-1.11.4/jquery-ui.js"></script>
<script src="assets/language-switcher/jquery.polyglot.language.switcher.js"></script>
<script src="assets/timepicker/timePicker.js"></script>
<script src="assets/bootstrap-sl-1.12.1/bootstrap-select.js"></script>                          
<script src="assets/html5lightbox/html5lightbox.js"></script>



<script src="js/custom.js"></script>
<script type="text/javascript">
  function getcareer(role) 
  {
$('#Roles').val(role);
$('#role').html(role);
  }
</script>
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


</body>


</html>