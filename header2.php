<?
$Pagename=basename($_SERVER['PHP_SELF']); 

?>
<link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:ital,wght@0,200;0,300;0,400;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap" rel="stylesheet">
<!-- <section class="slogan-area martop-minus tp-bod">
<div class="container">
<div class="row">
<div class="col-xl-12">
<div class="inner-content fix">


</div>
</div>    
</div>
</div>
</section> -->  
<!--  <header class="header-style1-area cnt-hd">
<div class="container">
<div class="row">
<div class="col-xl-12 col-lg-12 col-md-12">
<div class="header-style1 clearfix">
<div class="headers1-logo float-left">
<a href="index.php">
<img src="images/our/logo.jpg" style="width: 360px;" alt="Awesome Logo">
</a>
</div>   
<div class="headers1-header-right float-right cnt-mail-right">
<ul class="header-contact-info clearfix">

<li>
<div class="single-item">
<div class="icon">
<img src="images/icon/header-icon-2.png" alt="Awesome Image">
</div>
<div class="text">
<h3>Mail Us On</h3> 
<p class="p-col-ch">
<a class="p-col-ch" href="mailto:ravi@vcgreen.in">office@vcgreen.in</a></p>
<p class="p-col-ch"> <a class="p-col-ch" href="mailto:vasanth@vcgreen.in">   vasanth@vcgreen.in</a></p>   
</div>
</div>
</li>
<li>
<div class="single-item">
<div class="icon">
<img src="images/icon/header-icon-1.png" alt="Awesome Image">
</div>
<div class="text">

<h3>Contact us</h3>
<p> <a class="p-col-ch" href="tel:+91 9842313636"> +91 9842313636</a></p>
<p><a class="p-col-ch" href="tel:+91 9842213636"> +91 9842213636</a></p>

</div>
</div>
</li>
</ul>

</div>
</div>
</div>
</div>
</div>        
</header>   -->

<section class="mainmenu-area stricky mainmenu-area-top-header stricky">
<div class="container-fluid">
<div class="row">
<div class="col-xl-12">
<div class="inner-content inner-content-tp-head inner-content-mit-tab mainmenu-area inner-content-full-pc pa-rr clearfix">
<div class="headers1-logo float-left dis-n-img">
<a href="<?=get_absolute_directory_path()?>index.php" aria-label="vc green energy Projects">
<img  src="<?=get_absolute_directory_path()?>images/our/logo-1.png" style="width: 300px;" alt="Awesome Logo">
</a>
</div>
<nav class="main-menu main-menu-pc main-menu-mb clearfix head-wi">
<div class="pos-tp dis-tab-b dis-b" style="display:none;"><img class="pos-re-tp" src="<?=get_absolute_directory_path()?>images/our/logo-1.png" style="width: 200px;" alt="Awesome Logo"></div>
<div class="navbar-header navbar-header-mb clearfix">   	
<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
<span class="icon-bar"></span>
<span class="icon-bar"></span>
<span class="icon-bar"></span>
</button>
<!-- <li class="mobilecontact hd-di"><a class="head-set he-padd" href="tel: +91 9842313636"><i class="fa fa-phone i-ph" aria-hidden="true"></i>+91 98423 13636<br><br>+91 9842213636</a></li> -->
</div>
<div class="navbar-collapse collapse clearfix">
<ul class="navigation navigation-clr-000 navigation-someclearfix">
<li class="<? if($Pagename=='index.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>index.php" aria-label="vc green energy Projects">Home</a>

</li>
<li class=" <? if($Pagename=='solar-parks.php' || $Pagename=='solar-energy-companies.php' ||$Pagename=='solar-power-plants.php' || $Pagename=='solar-energy-company-in-coimbatore.php') { ?>current <? } ?>"><a href="<?=get_absolute_directory_path()?>solar-parks.php">Projects</a>
<!-- <ul>
<li><a href="solar-energy-companies.php">Completed Projects</a></li>
<li><a href="solar-power-plants.php">Ongoing Projects</a></li>
</ul> -->

</li>

<li class="<? if($Pagename=='power-sales.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>power-sales.php" aria-label="vc green energy Projects">Power Sales</a>
</li>
<li class="<? if($Pagename=='clients.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>clients.php" aria-label="vc green energy Projects">Clients</a>

</li>


<li class="dropdown <? if($Pagename=='solar-land-based-epc.php' || $Pagename=='rooftop-solar-installations.php' || $Pagename=='best-solar-companies-in-coimbatore.php' || $Pagename=='solar-power-plant-operations-and-maintenance.php') { ?>current <? } ?>"><a href="javascript:;" aria-label="vc green energy Projects">Services</a>
<ul>
<li><a href="<?=get_absolute_directory_path()?>solar-land-based-epc.php" aria-label="vc green energy Projects">Solar Land Based EPC</a></li>
<li><a href="<?=get_absolute_directory_path()?>rooftop-solar-installations.php" aria-label="vc green energy Projects">Solar Roof Top</a></li>
<li><a href="<?=get_absolute_directory_path()?>solar-power-plant-operations-and-maintenance.php" aria-label="vc green energy Projects">Operation & Maintenance</a></li>
<li><a href="<?=get_absolute_directory_path()?>best-solar-companies-in-coimbatore.php" aria-label="vc green energy Projects">Our Working Process</a></li>
<li><a href="<?=get_absolute_directory_path()?>solar-wind-power.php" aria-label="Solar/Wind Power Sales/Purchase">Solar Wind Power and Sales Purchase</a></li>
</ul>

</li>


<li class="dropdown <? if($Pagename=='best-solar-energy-company.php' || $Pagename=='project-support.php' || $Pagename=='solar-park-in-coimbatore.php' ||$Pagename=='list-of-solar-park-projects-coimbatore-tamil-nadu.php' || $Pagename=='solar-energy-companies-in-coimbatore.php') { ?>current <? } ?>"><a href="<?=get_absolute_directory_path()?>project-support.php">Projects Support</a>
<ul>
<li><a href="<?=get_absolute_directory_path()?>best-solar-energy-company.php" aria-label="vc green energy Projects">Loans</a></li>
<li><a href="<?=get_absolute_directory_path()?>solar-park-in-coimbatore.php" aria-label="vc green energy Projects">Legal Support</a></li>
<li><a href="<?=get_absolute_directory_path()?>list-of-solar-park-projects-coimbatore-tamil-nadu.php" aria-label="vc green energy Projects">Insurance Support</a></li>
<li><a href="<?=get_absolute_directory_path()?>solar-energy-companies-in-coimbatore.php" aria-label="vc green energy Projects">General Guarantee</a></li>
<li><a href="<?=get_absolute_directory_path()?>power-sales-support.php" aria-label="vc green energy Projects">Power Sales Support</a></li>
</ul>

</li>
<!-- <li class="<? if($Pagename=='solar-calculator.php') { ?>current<? } ?>"><a href="solar-calculator.php" aria-label="vc green energy Projects">Solar Calculator</a>

</li> -->


<li class="<? if($Pagename=='blog.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>blog.php" aria-label="vc green energy blog">Blog</a>

</li>
<li class="<? if($Pagename=='vc-green-energy.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>vc-green-energy.php" aria-label="vc green energy Projects">About us</a>

</li>

<li class="dropdown <? if($Pagename=='solar-installations.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>solar-installations.php" aria-label="vc green energy Projects">Contact Us</a>
<ul>
<li class="<? if($Pagename=='solar-projects-schools-colleges-hospitals.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>solar-projects-schools-colleges-hospitals.php" aria-label="vc green energy Projects">Enquiry</a>
</li>
<li class="<? if($Pagename=='power-sale-enquiry.php') { ?>current<? } ?>"><a href="<?=get_absolute_directory_path()?>power-sale-enquiry.php" aria-label="vc green energy Projects">Power Purchase and Sale Enquiry</a>

</li>

</ul>

</ul></div></nav>



</div>
</div>
</div>
</div>
</section>                 
<!--End mainmenu area--> 