<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Commercial and Industrial Solar Projects | Coimbatore | Tamil Nadu</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="keywords" content="commercial and industrial solar projects, commercial solar projects, Rooftop solar installations for schools, Rooftop solar installations for engineering, rooftop solar installations for foundry, textiles">
<meta name="description" content="Commercial and Industrial Solar Projects | Coimbatore | Tamil Nadu - VC Green Energy provides commercial solar projects and industrial solar projects">
<meta name="revisit after" content="8 days">
<meta name="robots" content="INDEX,FOLLOW">
<meta name="Googlebot" content="all, index, follow">
<meta http-equiv="Content-Type" content="text/html;charset=UTF-8">
<link rel="canonical" href="http://vcgreen.in">
<meta http-equiv="Cache-control" content="Public">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="author" content="VC Green Energy Private Limited">
<link rel="alternate" hreflang="en">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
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
<? include "header.php" ?>    
<section class="breadcrumb-area bd-ar" style="background: url(images/webimages/banner/commercial-and-industrial-solar-projects.jpg)">
<div class="container">
<div class="row">
<div class="col-xl-12">
<div class="inner-content clearfix">
<div class="title float-left">
<h1 class="h1-ab-us text-trans">Commercial and Industrial Solar Projects</h1>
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

<section id="blog-area" class="blog-style2-area">
<div class="container">
<? 
$select_blog = mysqli_query($conn,"select * from blogs where status=1 order by created_datetime desc");
if(mysqli_num_rows($select_blog) >> 0){
?>
<div class="row">
<? while($rows_blog = mysqli_fetch_array($select_blog)){
$blog_id=$rows_blog['id'];
$title=$rows_blog['title'];
$url=$rows_blog['url'];
$published_by=$rows_blog['published_by'];
$short_description=$rows_blog['short_description'];
$image1=$rows_blog['image1'];
$created_datetime=$rows_blog['created_datetime'];
$ProductSlog = str_replace(' ','-',$url);
?>
<div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
<div class="single-blog-post style2 wow fadeInLeft" data-wow-delay="0ms" data-wow-duration="1500ms">
<div class="img-holder">
<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>"> <img src="adminln/uploads/<?=$image1; ?>" alt=""></a>
<div class="post-date pst-dt">
<h3><span><?=date('F', strtotime($created_datetime))?></span><br> <?=date(' Y ', strtotime($created_datetime))?></h3>
</div>
</div>
<div class="text-holder">
<div class="meta-box">
<ul class="meta-info">
<li class="fnt-fam-1 clr-000"><b><?=$published_by; ?></b></li>

</ul> 
<div class="author-icon">
<span class="icon-user"></span>    
</div>  
</div>
<h2 class="blog-title blg-clr-cha"> <a href="<?=get_absolute_url('blog', $ProductSlog, '')?>" class="blogwordswrp fnt-fam"><?=$title; ?></a></h2>
<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><P class="blog-title blg-clr-cha blogwordswrp blg-wrk fnt-fam-1 clr-000 fnt-16 fnt-we-600"><?=$short_description; ?></P></a>  
</div>
</div>
</div>

<? } ?> </div>

<? } ?></div>
</section>
<? include "footer.php" ?> 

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


<!-- thm custom script -->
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