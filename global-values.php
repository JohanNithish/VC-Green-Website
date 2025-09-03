<?
date_default_timezone_set("Asia/Kolkata");
global $current_date;
global $current_datetime;
$current_date = date('Y-m-d');
$current_datetime = date('Y-m-d h:i:s',time());
$Pagename=basename($_SERVER['PHP_SELF']);


     
//global values for users starts
// $_SESSION['usermobile'] = $_COOKIE['UUSERMOBILE'];

if(isset($_SESSION['mobile']))
{
	global $User_Id;
	global $User_Name;
	global $User_Short_Name;
	global $User_Mobile;
	global $User_Email;
	global $User_State;
	global $User_Region_Type;
	global $Shipping_Cost;
	
    $sel_user=mysqli_query($conn,"select * from registration where mobile = '".$_SESSION['mobile']."' and is_active = '1' and is_deleted = '0'"); 


    if(mysqli_num_rows($sel_user) > 0)
    {

	$user_row_res=mysqli_fetch_array($sel_user);


	$User_Id = $user_row_res['id'];
	$User_Name = $user_row_res['name'];
	$User_Short_Name_Arr = explode(' ', $User_Name);
	$User_Short_Name = $User_Short_Name_Arr[0];
	$User_Mobile = $user_row_res['mobile'];
	$User_Email = $user_row_res['email'];
	$User_State = $user_row_res['state'];
	$User_Region_Type = $user_row_res['region_type'];

	}
}


$_SESSION['user_id']	=	session_id();
$suser_id = $_SESSION['user_id'];

//global values for users ends

?>