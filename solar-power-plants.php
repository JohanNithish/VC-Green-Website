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
	<title>Solar Power Plants | Coimbatore | Tamil Nadu | Salem | Chennai</title>


	
<meta name="keywords" content="solar power plants in Tamil Nadu, solar park projects, solar projects, solar projects in coimbatore, solar projects in Tamil Nadu, Ground mounted solar projects for commercial purpose">
<meta name="description" content="Solar Power Plants - VC Green Energy provides solar power plants in Chennai, Coimbatore, Salem, Madurai, Trichy, Tamil Nadu">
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
   


<section class="breadcrumb-area bd-ar" style="background: url(images/webimages/banner/solar-power-plants-in-coimbatore.jpg) no-repeat center center;z-index: unset;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="inner-content clearfix">
                    <div class="title fnt-25-line-2 float-left">
                       <h2 class="h1-ab-us wow fadeInLeft" data-wow-duration="3000ms">Ongoing Solar Projects</h2>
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
    <h1 class="text-center marg-btm-20">Solar Power Plants</h1>
    <div class="container">
        <div class="gallerybtn filter-menu1 filter-menu-active wow fadeInUp wow-animated wow-animated" data-wow-delay="0.3s" style="visibility: visible; animation-delay: 0.3s; animation-name: fadeInUp;">
     <a href="solar-parks.php" aria-label="vc green energy Projects">All Projects</a> 
    <a href="solar-energy-companies.php"  aria-label="vc green energy Projects">Completed Projects - 200 (MW)</a> 
    <a href="#" class="active" aria-label="vc green energy Projects">Ongoing Projects - 250 (MW)</a> 
    <a href="solar-energy-company-in-coimbatore.php"  aria-label="vc green energy Projects">Videos</a> 
    <a href="solar-gallery.php" aria-label="vc green energy Projects">Gallery</a> 
</div>
 <? 
$select_gallery=mysqli_query($conn,"select * from  gallery  where status='1' and type='Ongoing' order by id desc"); 
if(mysqli_num_rows($select_gallery) >> 0){
$SNO=0; while($rows_gallery = mysqli_fetch_array($select_gallery)){
$SNO = $SNO+1;
$gallery_id=$rows_gallery['id'];
$category_names=$rows_gallery['category_names'];
$price=$rows_gallery['price'];
$image1=$rows_gallery['image1'];
$image2=$rows_gallery['image2'];
$image3=$rows_gallery['image3'];
$image4=$rows_gallery['image4'];
$image5=$rows_gallery['image5'];
$image6=$rows_gallery['image6'];
$image7=$rows_gallery['image7'];
$image8=$rows_gallery['image8'];
$image9=$rows_gallery['image9'];
$image10=$rows_gallery['image10'];
$image11=$rows_gallery['image11'];
$map=$rows_gallery['map'];
$created_datetime=$rows_gallery['created_datetime'];
?>
        <h3 class="text-center marg-tp-30 marg-btm-20 fnt-fam-1 fnt-we-600"><?=$category_names ?></h3>
        <div class="row">
            
             <div class="col-xl-4">
              <div class="row">
    <div class="three-item-carousel-2 choose-carousel new-cur top-2 owl-carousel owl-theme">
<!-- Services Block Two -->
<?if($image1 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image1; ?>">
</div>
</div>
</div><? } ?>
<?if($image2 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image2; ?>">
</div>
</div>
</div><? } ?>
<?if($image3 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image3; ?>">
</div>
</div>
</div><? } ?>
<?if($image4 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image4; ?>">
</div>
</div>
</div><? } ?>
<?if($image5 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image5; ?>">
</div>
</div>
</div><? } ?>
<?if($image6 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image6; ?>">
</div>
</div>
</div><? } ?>
<?if($image7 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image7; ?>">
</div>
</div>
</div><? } ?>
<?if($image8 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image8; ?>">
</div>
</div>
</div><? } ?>
<?if($image9 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image9; ?>">
</div>
</div>
</div><? } ?>
<?if($image10 !=''){ ?>
<div class="services-block-two">
<div class="inner-box">
<div class="">
<img src="adminln/uploads/<?=$image10; ?>">
</div>
</div>
</div><? } ?>


</div>
</div>
            </div>
            <div class="col-xl-5 marg-mb-btm-15 self-cent map-txt">
              <a class="lightbox-image" data-fancybox="gallery" href="adminln/uploads/<?=$image11; ?>" aria-label="vc green energy Projects">
                <img class="wow fadeInRight marg-btm-20" data-wow-duration="3000ms" src="adminln/uploads/<?=$image11; ?>" >
</a>
                
            </div>
            <div class="col-xl-3 marg-mb-btm-15 self-cent map-txt iframe-wid">
              <? if($map!=''){ echo $map; } ?>
            </div>
        </div>
    <? } } ?>
    </div>
</section>
<section>
    <div class="container">
        <div class="row justify-content-center align-items-center">
            
              

            <div class="col-xl-6 text-center"><a class="lightbox-image" data-fancybox="gallery" href="images/webimages/ongoing-1.png" aria-label="vc green energy Projects"><img src="images/webimages/ongoing-1.png"></a></div>
            <div class="col-xl-6 text-center"><a class="lightbox-image" data-fancybox="gallery" href="images/webimages/ongoing-2.png" aria-label="vc green energy Projects"><img src="images/webimages/ongoing-2.png" class="mb-5 mt-2 m-lg-0"></a></div>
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