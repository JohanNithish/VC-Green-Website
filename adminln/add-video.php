<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$StatusBlog=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');


if($youtube_url !='')
{
$video_urlvalue=explode("v=", $youtube_url);
$videoid=$video_urlvalue[1];
}

$title = addslashes($title);
$description = addslashes($description);

if(isset($_POST['Submit']))
{

if($Submit=='Add')
{
$insert_gallery=mysqli_query($conn,"insert into gallery set type='Video', youtube_url = '$videoid', description = '$description', status = '$status', created_datetime = '$currentTime'");
if($insert_gallery)
{

$msg = 'Videos Added Successfully';
header('Location:add-video.php?msgs='.$msg);
}
else
{
$alert_msg = 'Could not able to add try once again!!!';
}

}

if($Submit=='Update')
{

$select_gallery_image=mysqli_query($conn,"select * from  gallery where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_gallery_image);

if($path1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}
}

$update_gallery=mysqli_query($conn,"update gallery set type='Video', youtube_url = '$videoid', description = '$description', status = '$status', modified_datetime='$currentTime' $img_subqry where id='$ID' ");
if($update_gallery)
{
$msg = 'Video Updated Successfully';
header('Location:add-video.php?msg='.$msg);
}
else
{
$alert_msg = 'Could not able to update try once again!!!';

}

}

}

if($act=='delete' && $id>0) 
{
$select_gallery_image=mysqli_query($conn,"select * from  gallery where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_gallery_image);

if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}

$gallery_DeleteValues = mysqli_query($conn,"delete from gallery where id = '$ID' ");
if($gallery_DeleteValues)
{
$alert_msg = 'Video Details Deleted Successfully';
header('Location:add-video.php?alert_msg='.$alert_msg);
}
else
{
$alert_msg = 'Could not able to delete try once again!!!';
header('Location:add-video.php?alert_msg='.$alert_msg);
}

}


if($ID !='') {
$select_gallery_id=mysqli_query($conn,"select * from  gallery where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_gallery_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}
if($_POST['act']=='ust')
{
ob_clean();
//echo $Status;
if($id != '' && $status != '')
{
$rs_UpdReg = mysqli_query($conn,"update gallery set status = '$status' where id = '$id'");
}
?>
<?
$rs_SelReg = mysqli_query($conn,"select * from gallery where id = '$id'");
if(mysqli_num_rows($rs_SelReg)>0)
{
$rows_Reg = mysqli_fetch_array($rs_SelReg);
}        
?>
<script>drwStatus('<?=$rows_Reg['id']?>', '<?=$rows_Reg['status']?>')</script>
<?
exit();
}

//ajax status activation ends
?>

<!-- ajax admin status activation and inactivation start !-->
<script language="javascript">

function chStatus(id,st){
//alert(id);
$.ajax({
url:'add-video.php',
data:'act=ust&id='+id+"&status="+st,      
type:'POST',
success:function(data){
//alert(data)  
drwStatus(id, st)
}        
});
}//alert(act);


</script>
<script>
function drwStatus(id, St){

if(St=='1'){

document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'0\')" title="Click To Change Active" class="btn btn-success padx-5 radius-30">Active</span>';
}  
else{
document.getElementById("spSt"+id).innerHTML = '<span style="cursor:pointer" onclick="chStatus(\''+id+'\',\'1\')" title="Click To change Inactive" class="btn btn-danger padx-5 radius-30">Inactive</span>';

}
}
</script>


<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
<div class="breadcrumb-title pe-3">Video Gallery</div>
<div class="ps-3">
<nav aria-label="breadcrumb">
<ol class="breadcrumb mb-0 p-0">
<li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
</li>
<li class="breadcrumb-item active" aria-current="page">Add Video Gallery</li>
</ol>
</nav>
</div>
</div>

<form action="#" method="post" enctype="multipart/form-data" name="form1">
<div class="row form-label">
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
<div class="col-xl-12 ">

<div class="card border-top border-0 border-4 border-primary">
<div class="card-body p-5">
<div class="card-title d-flex align-items-center">

<h5 class="mb-0 text-uppercase">Video Gallery Info</h5>
<hr/>
</div>
<hr>
<div class="row g-3">
<div class="col-md-6">
<label for="inputAddress" class="form-label">Title<span class="color-red"> (Max 100 char limit)</span></label>
<input class="form-control" id="inputAddress" placeholder="Title" name="description" maxlength="100" value="<?=stripslashes($description)?>" required>
</div>
<div class="col-md-6">
<label for="inputtext" class="form-label">Youtube URL</label>
<input type="text" class="form-control" id="youtube_url" name="youtube_url" placeholder="Youtube URL" value="<? if($youtube_url !=''){ echo "https://www.youtube.com/watch?v=".$youtube_url; }?>" >
<? if($youtube_url !=''){ ?>
<br>
<img class="thumb-img" src="http://img.youtube.com/vi/<?=$youtube_url?>/0.jpg" width="100" height="75" />
<? } ?>
</div>
<? /*
<div class="col-md-6">
<label for="inputLastName" class="form-label">Image (600px * 600px)</label>
<input class="form-control" type="file" id="image1" name="image1" <? if($image1 =='') { echo "required"; } ?>>
<br />
<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<!-- <a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> --><br> <img src="<?=$thumb_img_src1?>" style=" max-height:100px;">
<? } ?></div>
</div> */ ?>
<!-- <div class="col-md-6">
	</div> -->


<!-- <hr/> -->


<div class="col-6">
<label for="inputAddress" class="form-label width-100" >Status</label>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="1" <? if($status =='1' || $status=='') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Active</label>

</div>
<div class="form-check form-check-inline">
<input class="form-check-input" type="radio" name="status" id="status" value="0" <? if($status =='0') { echo 'checked'; } ?>>
<label class="form-check-label" for="inlineRadio1">Inactive</label>

</div>

</div>
</div>
</div>
</div>

</div>  

<div class="row g-3">

<div class="col-12 ">

<input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
</div>

</div>
</div>
</form>

<h6 class="mb-0 text-uppercase">List Video Gallery</h6>
<hr/>
<?  $select_gallery=mysqli_query($conn,"select * from  gallery  where 1=1 and type ='Video' $subqry order by id desc "); 
if(mysqli_num_rows($select_gallery)>>0){ 
?>

<div class="card">

<div class="card-body">

<div class="table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th style="display: none;">SNo</th>
<th >Date <br>Time</th>
<th >Video</th>
<!--  <th >Title</th> -->
<th >Description</th>
<th >Status</th>                         
<th>Action</th>
</tr>
</thead>
<tbody>
<?   
$SNo = 0;
while($row_gallery=mysqli_fetch_array($select_gallery))

{ 
$SNo = $SNo + 1; 
$gallery_id=$row_gallery['id'];
$title=$row_gallery['title'];

$youtube_url=$row_gallery['youtube_url'];
$status=$row_gallery['status'];
$description=$row_gallery['description'];
$created_datetime=$row_gallery['created_datetime'];
?>
<tr>
<td style="display: none;"><?=$SNo ;?></td>
<td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
<td><iframe width="200px" height="100px" src="https://www.youtube.com/embed/<?=$youtube_url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe></td>

<td><? echo wordwrap($description, 80, "<br />\n"); ?></td>

<td><div id="spSt<?=$gallery_id?>"></div>
<script>drwStatus('<?=$gallery_id?>', '<?=$status?>')</script></td>

<td>
<div class="d-flex order-actions">

<a href="add-video.php?id=<?=$gallery_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

<a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='add-video.php?act=delete&id=<?=$gallery_id ?> ' }"><i class="bx bxs-trash"></i></a>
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