<?php
$userid="";
$username="";
$usercontact="";
$useraddress="";
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
$selQry = "select * from tbl_user where user_id='".$_SESSION['uid']."'";
$row=$Con->query($selQry);
  $data=$row->fetch_assoc();
         $userid= $data['user_id'];
		$username= $data['user_name'];
		$useremail= $data['user_email'];
		$usercontact=$data['user_contact'];
		$useraddress=$data['user_address'];
if(isset($_POST['btn_submit'])) {
		  $name = $_POST['txt_name'];
		$email = $_POST['txt_email'];
		$contact= $_POST['txt_contact'];
		$address= $_POST['txt_address'];
		 $upQry="update tbl_user set  user_name='".$name."',user_email='".$email."',user_contact='".$contact."',user_address='".$address."' where user_id='".$userid."'";
		 if($Con->query($upQry))
		{
		  ?>
		   <script>
			 alert("profile updated");
			window.location="Myprofile.php";
			</script>
			  <?php
		  }
		}
	
 ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>EDIT-PROFILE</title>
<style>
table, td, th {
  border: 1px solid black;
  color: black;
}
</style>
</head>

<body>
<h2>Edit profile </h2>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
       <input name="txt_id" type="hidden" value="<?php echo $userid ?>" />
      <input type="text" name="txt_name" id="txt_name"  required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" minlength="3" value="<?php echo $username ?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" required value="<?php echo $useremail ?>" /></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact" required pattern="[6-9]{1}[0-9]{9}" 
                title="Phone number with 6-9 and remaing 9 digit with 0-9" maxlength="10"  value="<?php echo $usercontact ?>" /></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><label for="txt_address"></label>
      <input type="text" name="txt_address" id="txt_address"  required value="<?php echo $useraddress ?>"/></td>
    </tr>
    <tr>
      <td colspan="2" align="center"> <input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
</form>
</body>
</html>
<div style="height: 100px;"></div>
<?php include("Footer.php"); ?>
