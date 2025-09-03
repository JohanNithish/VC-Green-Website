<?php
$Pagename=basename($_SERVER['PHP_SELF']); 
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
$currentTime = date('Y-m-d H:i:s');
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<title>Solar Energy Company in Coimbatore</title>

<meta name="keywords" content="Solar energy company in Coimbatore, Solar energy company in Iyermalai, Solar energy company in Annapannai, Solar energy company in Konnaiyur, Solar energy company in Dindigul, Solar energy company in Erode, .Solar energy company in Dharmapuri">
<meta name="description" content="Solar Energy Company in Coimbatore - VC Green Energy Private Limited has done more than 9 solar parks. We have sucessfully installed various solar modules at the fastest sucessfully in various parts of Tamil Nadu">
	

<meta name="revisit after" content="8 days">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="Googlebot" content="all, index, follow">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link rel="canonical" href="http://vcgreen.in/solar-power-plants.php">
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

<body>
<div class="boxed_wrapper">


 
<?php include"header.php" ?>                 
   


<section class="breadcrumb-area bd-ar" style="background: url(images/webimages/banner/solar-energy-company-in-coimbatore.jpg) no-repeat center center;z-index: unset;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="inner-content clearfix">
                    <div class="title fnt-25-line-2 float-left">
                       <h2 class="h1-ab-us wow fadeInLeft" data-wow-duration="3000ms">Videos</h2>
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

<section class="marg-tp-30 marg-btm-40">
    <h2 class="text-center marg-btm-20">Solar Energy Company in Coimbatore</h2>
    <div class="container">
        <div class="gallerybtn filter-menu1 filter-menu-active wow fadeInUp wow-animated wow-animated" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
     <a href="solar-parks.php" aria-label="vc green energy Projects">All Projects</a> 
    <a href="solar-energy-companies.php"  aria-label="vc green energy Projects">Completed Projects - 200 (MW)</a> 
    <a href="solar-power-plants.php"  aria-label="vc green energy Projects">Ongoing Projects - 250 (MW)</a> 
    <a href="#" class="active" aria-label="vc green energy Projects">Videos</a> 
    <a href="solar-gallery.php" aria-label="vc green energy Projects">Gallery</a> 
</div>
<div class="row"> <? 
$select_gallery=mysqli_query($conn,"select * from  gallery  where status='1' and type='Video' order by id desc"); 
if(mysqli_num_rows($select_gallery) >> 0){
$SNO=0; while($rows_gallery = mysqli_fetch_array($select_gallery)){
$SNO = $SNO+1;
$gallery_id=$rows_gallery['id'];
$description=$rows_gallery['description'];
$youtube_url=$rows_gallery['youtube_url'];
$created_datetime=$rows_gallery['created_datetime'];
?>   

<div class="col-xl-4">
<iframe width="100%" height="350px" src="https://www.youtube.com/embed/<?=$youtube_url?>">
</iframe>
  </div> 
    <? } ?>      
        </div>
    <? }  ?>
    </div></div>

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

</body>


</html>