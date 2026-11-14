<?php require_once('../sys_dbconnection.php');  
$id=$_GET['id'];
$check=$_GET['flag'];
if($check==1)
{
    $q="Update annual_income_options SET status='disable' where id='$id'";
    header("location:add_income?ID='$id'&msg=delete&flag=1");
    mysqli_query($con,$q);
}
else
{
    $q="Update annual_income_options SET status='enable' where id='$id'";
    header("location:add_income?ID='$id'&msg=delete&flag=0");
    mysqli_query($con,$q);
}


exit;
?>