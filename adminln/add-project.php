<?php
function main() {
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');
$title = addslashes($title);
$description = addslashes($description);

if($youtube_url !='')
{
$video_urlvalue=explode("v=", $youtube_url);
$videoid=$video_urlvalue[1];
}
 

//add picture 1
$filename11 = $_FILES['file11']['name'];
$filesize11 = $_FILES['file11']['size'];

if($filename11 != '')
  {
$image_info1 = getimagesize($_FILES["file11"]["tmp_name"]);
$image_width1 = $image_info1[0];
$image_height1 = $image_info1[1];

$ext1 = strtolower(substr(strrchr($filename11, "."), 1));
  $image_size1 = ($filesize11 / 1024);
  
    if($ext1 == 'jpg' or $ext1 == 'jpeg' or $ext1 == 'gif' or $ext1 == 'png')
    {
      $path1 = time().''.str_replace(" ","",$filename11);
      $image_path1 = "uploads/gallery-images/".$path1;

      $up_path1 = "gallery-images/".$path1;
      copy($_FILES['file11']['tmp_name'],$image_path1);
      chmod($image_path1,0777);
      
      $img_subqry = ", image11 = '$up_path1'";
      
  // some settings
  $max_upload_width = 600;
  $max_upload_height = 600;
  
  $fld_name = 'file11';
  
// if uploaded image was JPG/JPEG
  if($_FILES[$fld_name]["type"] == "image/jpeg" || $_FILES[$fld_name]["type"] == "image/pjpeg"){  
    $image_source = imagecreatefromjpeg($_FILES[$fld_name]["tmp_name"]);
  }   
  // if uploaded image was GIF
  if($_FILES[$fld_name]["type"] == "image/gif"){  
    $image_source = imagecreatefromgif($_FILES[$fld_name]["tmp_name"]);
  } 
  // BMP doesn't seem to be supported so remove it form above image type test (reject bmps) 
  // if uploaded image was BMP
  if($_FILES[$fld_name]["type"] == "image/bmp"){  
    $image_source = imagecreatefromwbmp($_FILES[$fld_name]["tmp_name"]);
  }     
  // if uploaded image was PNG
  if($_FILES[$fld_name]["type"] == "image/png"){
    $image_source = imagecreatefrompng($_FILES[$fld_name]["tmp_name"]);
  }
  

  $tmb_remote_file = "uploads/gallery-images/".time().'thumb'.str_replace(" ","_",$_FILES[$fld_name]["name"]);
  $tmb_image_path11 = "gallery-images/".time().'thumb'.str_replace(" ","_",$_FILES[$fld_name]["name"]);
  imagejpeg($image_source,$tmb_remote_file,100);
  chmod($tmb_remote_file,0755);
  $img_subqry .= ", thumb_image11 = '$tmb_image_path11'";

echo $img_subqry;

  // get width and height of original image
  list($image_width, $image_height) = getimagesize($tmb_remote_file);
  if($image_width>$max_upload_width || $image_height >$max_upload_height){
    $proportions = $image_width/$image_height;
    if($image_width>$image_height){
      $new_width = $max_upload_width;
      //$new_height = round($max_upload_width/$proportions);
      $new_height = $max_upload_height;
    }   
    else{
      $new_height = $max_upload_height;
      //$new_width = round($max_upload_height*$proportions);
      $new_width = $max_upload_width;
    }   
    
    
    $new_image = imagecreatetruecolor($new_width , $new_height);
    $image_source = imagecreatefromjpeg($tmb_remote_file);
    
    imagecopyresampled($new_image, $image_source, 0, 0, 0, 0, $new_width, $new_height, $image_width, $image_height);
    imagejpeg($new_image,$tmb_remote_file,100);
    
    imagedestroy($new_image);
  }
  
  imagedestroy($image_source);
  
    }
}


// include "image-upload-script.php";
if(isset($_POST['Submit']))
{
if($filetext11 !=''){
$img_subqry .= ", image11 = '$filetext11'";
$img_subqry .= ", thumb_image11 = '$filetext11'";
}

if($filetext1 !=''){
$img_subqry .= ", image1 = '$filetext1'";
$img_subqry .= ", thumb_image1 = '$filetext1'";
}
if($filetext2 !=''){
$img_subqry .= ", image2 = '$filetext2'";
$img_subqry .= ", thumb_image2 = '$filetext2'";
}
if($filetext3 !=''){
$img_subqry .= ", image3 = '$filetext3'";
$img_subqry .= ", thumb_image3 = '$filetext3'";
}
if($filetext4 !=''){
$img_subqry .= ", image4 = '$filetext4'";
$img_subqry .= ", thumb_image4 = '$filetext4'";
}
if($filetext5 !=''){
$img_subqry .= ", image5 = '$filetext5'";
$img_subqry .= ", thumb_image5 = '$filetext5'";
}
if($filetext6 !=''){
$img_subqry .= ", image6 = '$filetext6'";
$img_subqry .= ", thumb_image6 = '$filetext6'";
}
if($filetext7 !=''){
$img_subqry .= ", image7 = '$filetext7'";
$img_subqry .= ", thumb_image7 = '$filetext7'";
}
if($filetext8 !=''){
$img_subqry .= ", image8 = '$filetext8'";
$img_subqry .= ", thumb_image8 = '$filetext8'";
}
if($filetext9 !=''){
$img_subqry .= ", image9 = '$filetext9'";
$img_subqry .= ", thumb_image9 = '$filetext9'";
}
if($filetext10 !=''){
$img_subqry .= ", image10 = '$filetext10'";
$img_subqry .= ", thumb_image10 = '$filetext10'";
}
if($map!=''){
$Embed_map=addslashes($map);
}
// echo $img_subqry;
if($Submit=='Add')
{
   $insert_gallery=mysqli_query($conn,"insert into gallery set category_names='$category_names', status = '$status', type = '$type', map = '$Embed_map', youtube_url = '$videoid', created_datetime = '$currentTime' $img_subqry ");
  
      if($insert_gallery)
   {

      $msg = 'Project Added Successfully';
      header('Location:list-project.php?msgs='.$msg);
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


if($filetext11 !='')
{ 
if($img_rows['image11'] !='')
{

unlink('uploads/'.$img_rows['image11']);
}
}

if($filetext1 !='')
{ 
if($img_rows['image1'] !='')
{

unlink('uploads/'.$img_rows['image1']);
}
}
if($filetext2 !='')
{ 
if($img_rows['image2'] !='')
{

unlink('uploads/'.$img_rows['image2']);
}
}
if($filetext3 !='')
{ 
if($img_rows['image3'] !='')
{

unlink('uploads/'.$img_rows['image3']);
}
}
if($filetext4 !='')
{ 
if($img_rows['image4'] !='')
{

unlink('uploads/'.$img_rows['image4']);
}
}
if($filetext5 !='')
{ 
if($img_rows['image5'] !='')
{

unlink('uploads/'.$img_rows['image5']);
}
}
if($filetext6 !='')
{ 
if($img_rows['image6'] !='')
{

unlink('uploads/'.$img_rows['image6']);
}
}
if($filetext7 !='')
{ 
if($img_rows['image7'] !='')
{

unlink('uploads/'.$img_rows['image7']);
}
}
if($filetext8 !='')
{ 
if($img_rows['image8'] !='')
{

unlink('uploads/'.$img_rows['image8']);
}
}
if($filetext9 !='')
{ 
if($img_rows['image9'] !='')
{

unlink('uploads/'.$img_rows['image9']);
}
}
if($filetext10 !='')
{ 
if($img_rows['image10'] !='')
{

unlink('uploads/'.$img_rows['image10']);
}
}
if($map!=''){
$Embed_map=addslashes($map);
}
   $update_gallery=mysqli_query($conn,"update gallery set category_names='$category_names',type = '$type', youtube_url = '$videoid', map = '$Embed_map', modified_datetime='$currentTime' $img_subqry where id='$ID' ");
      if($update_gallery)
   {
      $msg = 'Project Updated Successfully';
      header('Location:list-project.php?msg='.$msg);
   }
   else
   {
      $alert_msg = 'Could not able to update try once again!!!';
    
   }

}

}

if($ID !='') {
$select_gallery_id=mysqli_query($conn,"select * from  gallery where id='$ID' "); 
$rows_R=mysqli_fetch_array($select_gallery_id);
foreach($rows_R as $K1=>$V1) $$K1 = $V1;
}

?>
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
}
</script>

<style>
input:required:focus {
border: 2px solid red;
outline: none;
}
</style>
 <script src="crop/jquery.min.js"></script>  
<script src="crop/bootstrap.min.js"></script>
<script src="crop/croppie.js"></script>
<link rel="stylesheet" href="crop/croppie.css"/>
  <body>

<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
               <div class="breadcrumb-title pe-3">Project</div>
               <div class="ps-3">
                  <nav aria-label="breadcrumb">
                     <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt color-0d6f00"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Add Project</li>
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
                           
                          <h5 class="mb-0 text-uppercase">Project Info</h5>
                  <hr/>
                        </div>
                        <hr>
                        <div class="row g-3">
                          
                           <div class="col-md-6">
                              <label for="inputtext" class="form-label">Project Name</label>
                              <input type="text" class="form-control" id="category_names" name="category_names" placeholder="Category Name" value="<?=$category_names; ?>" required>
                           </div>


<div class="col-md-6">
<label for="inputLastName" class="form-label">Map Image<span class="color-red"> (Use compressed image only 1500 * 706)</span></label>
<input class="form-control" type="file" id="file11" name="file11" <? if($image11 =='') { echo "required"; } ?> >
<input type="hidden" name="filetext11" value="<?=$profile_picture; ?>" class="form-control" id="profile_images11" placeholder="profile_images" >
<br>
<div id="output11">
<? if($image11 !='') { if(file_exists('uploads/'.$thumb_image11)) { $thumb_img_src11 = 'uploads/'.$thumb_image11; } else { $thumb_img_src11 = 'uploads/'.$image11; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,11)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src11?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image11"></div>
</div>
                           <div class="col-md-6">
                              <label for="inputtext" class="form-label">Embed a Map <span class="color-red"> (Url)</span></label>
                              <input type="text" class="form-control" id="map" name="map" placeholder="Embed Map" value="<?=htmlspecialchars($map, ENT_QUOTES, 'UTF-8'); ?>" >
                           </div>
                           
                                  <div class="col-2">
                    <label for="inputAddress" class="form-label width-100" >Project Type</label>
                    <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="type" id="type" value="Completed" <? if($type =='Completed' || $type=='') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Completed </label>

                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="radio" name="type" id="type" value="Ongoing" <? if($type =='Ongoing') { echo 'checked'; } ?>>
                  <label class="form-check-label" for="inlineRadio1">Ongoing </label>

                </div>

                  </div>
                    <div class="col-2">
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

<div class="col-md-6">
<label for="inputLastName" class="form-label">Image <span class="color-red"> (Use compressed image only 1000 * 1000)</span></label>
<input class="form-control" type="file" id="file1" name="file1" <? if($image1 =='') { echo "required"; } ?> onchange="preview(1)">
<input type="text" name="filetext1" value="<?=$profile_picture; ?>" class="form-control input-hidden" id="profile_images1" placeholder="profile_images" <? if($image1 =='') { echo "required"; } ?>>

<div id="output1">
<? if($image1 !='') { if(file_exists('uploads/'.$thumb_image1)) { $thumb_img_src1 = 'uploads/'.$thumb_image1; } else { $thumb_img_src1 = 'uploads/'.$image1; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,1)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a> <br> <img src="<?=$thumb_img_src1?>" style=" max-height:100px;">
<? } ?></div>
<div id="uploaded_image1"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 2</label>
<input class="form-control" type="file" id="file2" name="file2" onchange="preview(2)">
<input type="hidden" name="filetext2" value="<?=$profile_picture; ?>" class="form-control" id="profile_images2" placeholder="profile_images" >
<br>
<div id="output2">
<? if($image2 !='') { if(file_exists('uploads/'.$thumb_image2)) { $thumb_img_src2 = 'uploads/'.$thumb_image2; } else { $thumb_img_src2 = 'uploads/'.$image2; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,2)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src2?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image2"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 3</label>
<input class="form-control" type="file" id="file3" name="file3" onchange="preview(3)">
<input type="hidden" name="filetext3" value="<?=$profile_picture; ?>" class="form-control" id="profile_images3" placeholder="profile_images" >
<br>
<div id="output3">
<? if($image3 !='') { if(file_exists('uploads/'.$thumb_image3)) { $thumb_img_src3 = 'uploads/'.$thumb_image3; } else { $thumb_img_src3 = 'uploads/'.$image3; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,3)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src3?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image3"></div>
</div>


<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 4</label>
<input class="form-control" type="file" id="file4" name="file4" onchange="preview(4)">
<input type="hidden" name="filetext4" value="<?=$profile_picture; ?>" class="form-control" id="profile_images4" placeholder="profile_images" >
<br>
<div id="output4">
<? if($image4 !='') { if(file_exists('uploads/'.$thumb_image4)) { $thumb_img_src4 = 'uploads/'.$thumb_image4; } else { $thumb_img_src4 = 'uploads/'.$image4; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,4)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src4?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image4"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 5</label>
<input class="form-control" type="file" id="file5" name="file5" onchange="preview(5)">
<input type="hidden" name="filetext5" value="<?=$profile_picture; ?>" class="form-control" id="profile_images5" placeholder="profile_images" >
<br>
<div id="output5">
<? if($image5 !='') { if(file_exists('uploads/'.$thumb_image5)) { $thumb_img_src5 = 'uploads/'.$thumb_image5; } else { $thumb_img_src5 = 'uploads/'.$image5; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,5)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src5?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image5"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 6</label>
<input class="form-control" type="file" id="file6" name="file6" onchange="preview(6)">
<input type="hidden" name="filetext6" value="<?=$profile_picture; ?>" class="form-control" id="profile_images6" placeholder="profile_images" >
<br>
<div id="output6">
<? if($image6 !='') { if(file_exists('uploads/'.$thumb_image6)) { $thumb_img_src6 = 'uploads/'.$thumb_image6; } else { $thumb_img_src6 = 'uploads/'.$image6; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,6)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src6?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image6"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 7</label>
<input class="form-control" type="file" id="file7" name="file7" onchange="preview(7)">
<input type="hidden" name="filetext7" value="<?=$profile_picture; ?>" class="form-control" id="profile_images7" placeholder="profile_images" >
<br>
<div id="output7">
<? if($image7 !='') { if(file_exists('uploads/'.$thumb_image7)) { $thumb_img_src7 = 'uploads/'.$thumb_image7; } else { $thumb_img_src7 = 'uploads/'.$image7; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,7)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src7?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image7"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 8</label>
<input class="form-control" type="file" id="file8" name="file8" onchange="preview(8)">
<input type="hidden" name="filetext8" value="<?=$profile_picture; ?>" class="form-control" id="profile_images8" placeholder="profile_images" >
<br>
<div id="output8">
<? if($image8 !='') { if(file_exists('uploads/'.$thumb_image8)) { $thumb_img_src8 = 'uploads/'.$thumb_image8; } else { $thumb_img_src8 = 'uploads/'.$image8; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,8)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src8?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image8"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 9</label>
<input class="form-control" type="file" id="file9" name="file9" onchange="preview(9)">
<input type="hidden" name="filetext9" value="<?=$profile_picture; ?>" class="form-control" id="profile_images9" placeholder="profile_images" >
<br>
<div id="output9">
<? if($image9 !='') { if(file_exists('uploads/'.$thumb_image9)) { $thumb_img_src9 = 'uploads/'.$thumb_image9; } else { $thumb_img_src9 = 'uploads/'.$image9; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,9)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src9?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image9"></div>
</div>

<div class="col-md-6">
<label for="inputLastName" class="form-label"><!-- <span class="color-red">Use compressed image only 500 * 500</span><br> -->Image 10</label>
<input class="form-control" type="file" id="file10" name="file10" onchange="preview(10)">
<input type="hidden" name="filetext10" value="<?=$profile_picture; ?>" class="form-control" id="profile_images10" placeholder="profile_images" >
<br>
<div id="output10">
<? if($image10 !='') { if(file_exists('uploads/'.$thumb_image10)) { $thumb_img_src10 = 'uploads/'.$thumb_image10; } else { $thumb_img_src10 = 'uploads/'.$image10; } ?>
<a href="javascript:;" onclick="imagedelete(<?=$ID; ?>,10)"> <i class="fadeIn animated bx bx-trash-alt imagetrash"></i></a><br><img src="<?=$thumb_img_src10?>" style=" max-height:100px;" >
<? } ?></div>
<div id="uploaded_image10"></div>
</div>


<div class="col-md-6">
<label for="inputtext" class="form-label">Youtube URL</label>
<input type="text" class="form-control" id="youtube_url" name="youtube_url" placeholder="Youtube URL" value="<? if($youtube_url !=''){ echo "https://www.youtube.com/watch?v=".$youtube_url; }?>" >
<? if($youtube_url !=''){ ?>
<br>
<img class="thumb-img" src="http://img.youtube.com/vi/<?=$youtube_url?>/0.jpg" width="100" height="75" />
<? } ?>
</div>

                            <div class="col-12 ">
                    
                     <input type="submit" name="Submit" class="btn btn-primary px-5 aling-cent" value="<? if($ID !='') {   echo  "Update"; } else echo "Add";?>" >
                  </div>

                         
                        </div>
                     </div>
                  </div>
                 
               </div>  
   
            </div>
            </form>
<div id="uploadimageModal" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
    <a href="Javascript:void" class="btn-cropclose" onclick="modalclose();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo" style="width:100%;"></div>
</div>

<input type="hidden" id="idval">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image">Upload</button>
</div>
</div>
</div>
</div>
</div>
</div>





<!-- <div id="uploadimageModal1" class="modal" role="dialog">
<div class="modal-dialog cropimg">
<div class="modal-content">
<div class="modal-body">
    <a href="Javascript:void" class="btn-cropclose" onclick="modalclose1();"><img src="https://icones.pro/wp-content/uploads/2022/05/icone-fermer-et-x-rouge.png" width="25px"></a>

<div class="row">
<div class="col-md-12 text-center">
<div id="image_demo1" style="width:100%;"></div>
</div>

<input type="hidden" id="idval1">
<div class="col-md-12 text-center mb-1">
<button type="button" class="btn btn-success crop_image1">Upload</button>
</div>
</div>
</div>
</div>
</div>


</div> -->





<script>  
$(document).ready(function(){

    $image_crop = $('#image_demo').croppie({
    enableExif: true,
    viewport: {
      width:510,
      height:510,
      type:'square' //circle
    },
    boundary:{
      width:500,
      height:500
    }
  });



$('.crop_image').click(function(event){
// var crp =$("#idval").val();
// if(crp==11){
// wid = 1500;
// hei = 706;
// }else{
// wid = 1000;
// hei = 706;
// }
    $image_crop.croppie('result', {
      type: 'canvas',
      quality :0.8,
      format:'webp',
      size: 'viewport',size: { width: 1000, height: 1000 }
    }).then(function(response){

    var ID =$("#idval").val();
      $.ajax({
        url:"upload.php",
        type: "POST",
        data:{"image": response,"ID": ID},
        success:function(data)
        {
          $('#uploadimageModal').modal('hide');
          $('#uploaded_image'+ID).html(data);
        }
      });
    })
  });

});  


function preview(id)
{
var dc = document.getElementById("file"+id).files;
$("#idval").val(id);

var idnum =$("#idval").val();

var reader = new FileReader();
reader.onload = function (event) {
$image_crop.croppie('bind', {
url: event.target.result
}).then(function(){
console.log('jQuery bind complete');
});
} 
reader.readAsDataURL(dc[0]);
$('#uploadimageModal').modal('show');
}
function modalclose(){
    $('#uploadimageModal').modal('hide');

}
function imagedelete(id,value) {

if(confirm('Are you sure want to delete this image?')) {
$.ajax({
url: "ajax-image-delete.php", 
type: "POST",
data: "product_id="+id+"&imagetype="+value,
success: function(result){

$("#output"+value).html(result);
}}); 
}
}
</script>
<?php
}
include 'template.php';
?>