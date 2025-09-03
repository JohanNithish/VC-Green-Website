<?php
function main() { 
extract($_REQUEST);
include 'dilg/cnt/join.php';
include 'global-functions.php';
$ID=$_GET['id'];
$StatusBlog=$_GET['status'];
date_default_timezone_set('Asia/Kolkata');
$currentTime = date('Y-m-d H:i:s');

if($act=='delete' && $id>0) 
{
$select_gallery_image=mysqli_query($conn,"select * from  gallery where id='$ID' "); 

$img_rows=mysqli_fetch_array($select_gallery_image);

    
if($img_rows['image1'] !='')
{
unlink('uploads/'.$img_rows['image1']);
unlink('uploads/'.$img_rows['thumb_image1']);

}
if($img_rows['image2'] !='')
{
unlink('uploads/'.$img_rows['image2']);
unlink('uploads/'.$img_rows['thumb_image2']);

}
if($img_rows['image3'] !='')
{
unlink('uploads/'.$img_rows['image3']);
unlink('uploads/'.$img_rows['thumb_image3']);

}
if($img_rows['image4'] !='')
{
unlink('uploads/'.$img_rows['image4']);
unlink('uploads/'.$img_rows['thumb_image4']);

}
if($img_rows['image5'] !='')
{
unlink('uploads/'.$img_rows['image5']);
unlink('uploads/'.$img_rows['thumb_image5']);

}
if($img_rows['image6'] !='')
{
unlink('uploads/'.$img_rows['image6']);
unlink('uploads/'.$img_rows['thumb_image6']);

}
if($img_rows['image7'] !='')
{
unlink('uploads/'.$img_rows['image7']);
unlink('uploads/'.$img_rows['thumb_image7']);

}
if($img_rows['image8'] !='')
{
unlink('uploads/'.$img_rows['image8']);
unlink('uploads/'.$img_rows['thumb_image8']);

}
if($img_rows['image9'] !='')
{
unlink('uploads/'.$img_rows['image9']);
unlink('uploads/'.$img_rows['thumb_image9']);

}
if($img_rows['image10'] !='')
{
unlink('uploads/'.$img_rows['image10']);
unlink('uploads/'.$img_rows['thumb_image10']);

}
    
    $gallery_DeleteValues = mysqli_query($conn,"delete from gallery where id = '$ID' ");
   if($gallery_DeleteValues)
   {
      $alert_msg = 'Project Details Deleted Successfully';
      header('Location:list-project.php?alert_msg='.$alert_msg);
   }
   else
   {
      $alert_msg = 'Could not able to delete try once again!!!';
      header('Location:list-project.php?alert_msg='.$alert_msg);
   }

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
            url:'list-project.php',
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
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
          <div class="breadcrumb-title pe-3">Project</div>
          <div class="ps-3">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb mb-0 p-0">
                <li class="breadcrumb-item"><a href="home.php"><i class="bx bx-home-alt color-0d6f00"></i></a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">List Project</li>
              </ol>
            </nav>
          </div>
          <div class="ms-auto">
            <div class="col">
                    <!-- Button trigger modal -->
                    <a href="add-project.php" class="btn btn-primary">Create Project</a>
                  </div>
          </div>
        </div>        
        <h6 class="mb-0 text-uppercase">List Project</h6>
        <hr/>
        <?  $select_gallery=mysqli_query($conn,"select * from  gallery  where 1=1 $subqry and type='Ongoing' or type='Completed' order by id desc "); 
                        if(mysqli_num_rows($select_gallery)>>0){ 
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
                   <th >Date <br>Time</th>
                           <th >Image</th>
                           <th >Project Name</th>
                           <th >Project Type</th>
                            <th >Videos</th>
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
                                 $category_names=$row_gallery['category_names'];
                             
                                 $image1=$row_gallery['image1'];
                                 $status=$row_gallery['status'];
                                 $type=$row_gallery['type'];
                                 $youtube_url=$row_gallery['youtube_url'];
                                 $created_datetime=$row_gallery['created_datetime'];
                                 ?>
                  <tr>
                    <td style="display: none;"><?=$SNo ;?></td>
                     <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
                   <td><? if($image1 !='') { ?><img src="uploads/<?=$image1; ?>" class="aling-cent" width="60px;;"><? } ?></td>
                   <td><?=$category_names;?></td>
                   <td><?=date('d-m-Y', strtotime($created_datetime))?><br><?=date('h:i A', strtotime($created_datetime))?></td>  
<td><? if($youtube_url !='') { ?><iframe width="200px" height="100px" src="https://www.youtube.com/embed/<?=$youtube_url; ?>?rel=0&showinfo=0&modestbranding=1&autohide=1&controls=0&fs=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe><?}else{echo "--";} ?></td>
                    <td><?=$type;?></td>
                              
                             <td><div id="spSt<?=$gallery_id?>"></div>
            <script>drwStatus('<?=$gallery_id?>', '<?=$status?>')</script></td>
            
                    <td>
                      <div class="d-flex order-actions">
                        
                         <a href="add-project.php?id=<?=$gallery_id ?>" class="btn btn-add btn-sm" ><i class="bx bxs-edit"></i></a>

                        <a href="#" class="" data-toggle="modal" data-target="#customer2" onClick="if(confirm('Are you sure want to delete this?')) { window.location.href='list-project.php?act=delete&id=<?=$gallery_id ?> ' }"><i class="bx bxs-trash"></i></a>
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