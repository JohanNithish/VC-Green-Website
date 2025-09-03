<?
ob_start();
ob_clean();
include 'adminln/dilg/cnt/join.php';
extract($_REQUEST);
include "global-values.php";
include "global-functions.php";
$Test = $_GET['slug_url'];
$url = str_replace('-',' ',$Test);

$select_product_id=mysqli_query($conn,"select * from blogs where url='$url' limit 1"); 
$rows_R=mysqli_fetch_array($select_product_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;

?>
<!DOCTYPE html>
<html lang="en">


<head>
<meta charset="UTF-8">
<title>Solar Projects | Coimbatore | Salem | Chennai | Madurai | Trichy</title>


<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="keywords" content="solar projects, ground mounted solar projects for hospitals, ground mounted solar projects for manufacturing industries, ground mounted solar projects for mills, ground mounted solar projects for schools, colleges">
<meta name="description" content="Solar Installations | Coimbatore | Salem | Chennai | Madurai | Trichy - VC Green Energy provides ground mounted and rooftop solar projects in and around Tamil Nadu">
<!-- For IE -->
<meta http-equiv="X-UA-Compatible" content="IE=edge">


<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/style.css">

<link rel="stylesheet" href="<?=get_absolute_directory_path()?>css/responsive.css">
<link rel="shortcut icon" href="<?=get_absolute_directory_path()?>images/our/favicon.jpg" type="image/x-icon">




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
    .text-1 p{
        font-size: 16px !important;
        color: #000 !important;
        padding-bottom: 5px !important;
        line-height: 25px;
        font-family: 'Nunito Sans', sans-serif !important;
        font-weight: 600;

    }
     .text-1 h1{
        font-size: 30px !important;
        color: #000 !important;
        padding-bottom: 15px !important;
        line-height: 25px;
        font-family: 'Nunito Sans', sans-serif !important;

    }
     .text-1 h2{
       font-size: 27px !important;
        color: #000 !important;
        padding-bottom: 15px !important;
        line-height: 25px;
        font-family: 'Nunito Sans', sans-serif !important;

    }
     .text-1 h3{
        font-size: 24px !important;
        color: #000 !important;
        padding-bottom: 15px !important;
        line-height: 25px;
        font-family: 'Nunito Sans', sans-serif !important;

    }
     .text-1 h4{
        font-size: 20px !important;
        color: #000 !important;
        padding-bottom: 10px !important;
        line-height: 25px;
        font-family: 'Nunito Sans', sans-serif !important;

    } .text-1 h5{
        font-size: 18px !important;
        color: #000 !important;
        padding-bottom: 10px !important;
        line-height: 25px;
        font-family: 'Nunito Sans', sans-serif !important;

    }
    .text-1 h6{
        font-size: 18px !important;
        color: #000 !important;
        padding-bottom: 10px !important;
        line-height: 25px;
        font-family: 'Nunito Sans', sans-serif !important;

    }
.text-1 ul li{
 font-size: 16px !important;
        color: #000 !important;
        padding-bottom: 10px !important;
        list-style: disc;
}
</style>
<body>
<div class="boxed_wrapper">


<? include "header2.php" ?>   


<section class="breadcrumb-area bd-ar" style="background: url(<?=get_absolute_directory_path()?>images/webimages/banner/commercial-and-industrial-solar-projects.jpg) no-repeat center center;z-index: unset;">
<div class="container">
<div class="row">
<div class="col-xl-12">
<div class="inner-content clearfix">
<div class="title float-left">
<h1 class="h1-ab-us"><?=$url; ?></h1>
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
<section id="blog-area" class="blog-large-area">
<div class="container">
    <h1 class="text-center fnt-fam-1 marg-btm-20">Solar Projects</h1>
<div class="row">
<div class="col-xl-8 col-lg-7 col-md-12 col-sm-12">
<div class="blog-post">
<div class="single-blog-post style3">
<div class="img-holder">
<img class="" src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="image">

<div class="post-date pst-dt">
<h3><span><?=date('F', strtotime($created_datetime))?></span><br> <?=date(' Y ', strtotime($created_datetime))?></h3>
</div>
</div>
<div class="text-holder">
<h2 class="blog-title  fnt-fam"><?=$title; ?></h2>
<div class="meta-box">
<ul class="meta-info">
<li><b><?=$published_by; ?></b></li>

</ul> 
<div class="author-icon">
<span class="icon-user"></span>    
</div>  
</div> 
<div class="text text-1">
<p class="fnt-fam-1 fnt-16 clr-000"><?=$content; ?></p>
</div>  
</div>

</div>


</div>

</div>

<!--Start sidebar Wrapper-->
<div class="col-xl-4 col-lg-5 col-md-7 col-sm-12">
<div class="sidebar-wrapper">


<div class="single-sidebar popular-post-box">
<div class="sec-title sidebar-title">
<div class="title">Popular Post</div>
<div class="border-box"></div>
</div>
<ul class="popular-post">
<? 
$select_blog = mysqli_query($conn,"select * from blogs where status=1 and url !='$url' order by id desc limit 4");
if(mysqli_num_rows($select_blog) >> 0){
while($rows_blog = mysqli_fetch_array($select_blog)){
$blog_id=$rows_blog['id'];
$title=$rows_blog['title'];
$url=$rows_blog['url'];
$published_by=$rows_blog['published_by'];
$short_description=$rows_blog['short_description'];
$image1=$rows_blog['image1'];
$created_datetime=$rows_blog['created_datetime'];
$ProductSlog = str_replace(' ','-',$url);
?> 
<li>
<div class="img-holder">
<a href="<?=get_absolute_url('blog', $ProductSlog, '')?>"><img src="<?=get_absolute_directory_path()?>adminln/uploads/<?=$image1; ?>" alt="Image"></a>

<div class="box">
<div class="content">


</div>
</div>
</div>
<div class="title-holder">
<span><?=date('M Y', strtotime($created_datetime))?></span>
<h5 class="post-title"><a href="<?=get_absolute_url('blog', $ProductSlog, '')?>" class="blogwordswrp" style="height: 50px;"><?=$title; ?></a></h5>
</div>
</li>
<? } } ?>
</ul>
</div>


</div>

</div>
</div>
</section> 
<? include "footer2.php" ?>


</div>  


<script src="<?=get_absolute_directory_path()?>js/jquery.js"></script>
<script src="<?=get_absolute_directory_path()?>js/wow.js"></script>
<script src="<?=get_absolute_directory_path()?>js/bootstrap.bundle.min.js"></script>
<script src="<?=get_absolute_directory_path()?>js/jquery.fancybox.js"></script>
<script src="<?=get_absolute_directory_path()?>js/jquery.countTo.js"></script>
<script src="<?=get_absolute_directory_path()?>js/appear.js"></script>
<script src="<?=get_absolute_directory_path()?>js/owl.js"></script>
<script src="<?=get_absolute_directory_path()?>js/validation.js"></script>
<script src="<?=get_absolute_directory_path()?>js/jquery.mixitup.min.js"></script>
<script src="<?=get_absolute_directory_path()?>js/isotope.js"></script>
<script src="<?=get_absolute_directory_path()?>js/jquery.paroller.min.js"></script>
<script src="<?=get_absolute_directory_path()?>js/jquery.easing.min.js"></script>
<script src="<?=get_absolute_directory_path()?>js/jquery.enllax.min.js"></script>
<script src="http://maps.google.com/maps/api/js?key=AIzaSyB2uu6KHbLc_y7fyAVA4dpqSVM4w9ZnnUw"></script>
<script src="<?=get_absolute_directory_path()?>js/gmaps.js"></script>
<script src="<?=get_absolute_directory_path()?>js/map-helper.js"></script>

<script src="<?=get_absolute_directory_path()?>assets/jquery-ui-1.11.4/jquery-ui.js"></script>
<script src="<?=get_absolute_directory_path()?>assets/language-switcher/jquery.polyglot.language.switcher.js"></script>
<script src="<?=get_absolute_directory_path()?>assets/timepicker/timePicker.js"></script>
<script src="<?=get_absolute_directory_path()?>assets/bootstrap-sl-1.12.1/bootstrap-select.js"></script>                          
<script src="<?=get_absolute_directory_path()?>assets/html5lightbox/html5lightbox.js"></script>


<script src="<?=get_absolute_directory_path()?>js/custom.js"></script>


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