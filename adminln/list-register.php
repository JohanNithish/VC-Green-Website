<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];

date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


if($act=='delete' && $id>0) 
{


$register_DeleteValues = mysqli_query($conn,"delete from career_registration where id = '$ID' ");
if($register_DeleteValues)
{
$alert_msg = 'Register Details Deleted Successfully';
header('Location:list-register.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:list-register.php?alert_msg='.$alert_msg);
}

}
?>


<!--breadcrumb-->
<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Registration</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">List Registration</li>
</ol>
</nav>
</div>

</div>

<h6 class="mb-0 text-uppercase">List Registration</h6>
<hr/>
<?  $select_register=mysqli_query($conn,"select * from  career_registration  where 1=1 $subqry order by id desc "); 

if(mysqli_num_rows($select_register)>>0){ 

?>
<? if($msg !=''){ ?><div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-check-circle"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Success Alerts</h6>
<div class="text-white"><?=$msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<? if($alert_msg !=''){ ?> <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
<div class="d-flex align-items-center">
<div class="font-35 text-white"><i class="bx bxs-message-square-x"></i>
</div>
<div class="ms-3">
<h6 class="mb-0 text-white">Alerts</h6>
<div class="text-white"><?=$alert_msg; ?></div>
</div>
</div>
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div> <? } ?>
<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th style="display: none;">SNo</th>
<th >Date & Time</th>
<th >Name</th>
<th >Mobile Number</th>
<th >Email</th>
<th >Role</th>
<th >Resume</th>


<th>Action</th>

</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_register=mysqli_fetch_array($select_register))

{ 
$SNo = $SNo + 1; 
$register_id=$row_register['id'];
$name=$row_register['name'];
$email=$row_register['email'];
$role=$row_register['role'];
$phone_number=$row_register['phone_number'];


 $uploads=$row_register['uploads'];

$created_datetime=$row_register['created_datetime'];

?>
<tr>
<td style="display: none;"><?=$SNo ;?></td>
<td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  


<td><? echo wordwrap($name, 20, "<br />\n"); ?></td>
<td><? echo wordwrap($email, 20, "<br />\n"); ?></td>
<td><?=$phone_number; ?></td>
<td><?=$role; ?></td>

 <td><? if($uploads !='') { ?><a download href="uploads/<?=$uploads; ?>"><img src="assets/images/our/pdf.png" style="width: 30px;"></a><? } ?></td> 
<td>
<div class="d-flex order-actions">

<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-register.php?act=delete&id=<?=$register_id ?> ' }"><i class="bx bxs-trash"></i></a>
</div>
</td>
</tr>
<? } ?>

</tbody>

</table>
</div>
</div>
</div>
<? } else { echo "No Records Found";  } ?>

<?php

}

include 'template.php';

?>