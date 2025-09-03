<?php

//upload.php

if(isset($_POST["image"]))
{
	$data = $_POST["image"];
	$idimg = $_POST["ID"];
	$image_array_1 = explode(";", $data);

	$image_array_2 = explode(",", $image_array_1[1]);

	$data = base64_decode($image_array_2[1]);

	$imageName = time() . '.jpg';

	file_put_contents('uploads/gallery-images/'.$imageName, $data);

	echo '<img src="uploads/gallery-images/'.$imageName.'" class="img-thumbnail" width="80px"/>';

}

?>
<script>
$('#profile_images<?=$idimg; ?>').val('gallery-images/<?=$imageName; ?>');
</script>