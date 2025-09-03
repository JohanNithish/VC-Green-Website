<?
ob_start();
ob_clean();
session_start();
include 'dilg/cnt/join.php';

include "global-functions.php";
extract($_REQUEST);
$product_id = $_POST['product_id'];
$imagetype=$_POST['imagetype'];

if($product_id !=''){
$select_product_image=mysqli_query($conn,"select * from  gallery where id='$product_id' "); 
$img_rows=mysqli_fetch_array($select_product_image);

$delimage = $img_rows['image'.$imagetype];
$delthumpimage = $img_rows['thumb_image'.$imagetype];
if($delimage !=''){
 unlink('uploads/'.$delimage);
 if($delimage != $delthumpimage){
  unlink('uploads/'.$delthumpimage);
 }
}
 $update_product=mysqli_query($conn,"update gallery set image".$imagetype." = '',thumb_image".$imagetype." = '' where id='$product_id' ");

}