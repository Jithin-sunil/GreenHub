<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
if(isset($_POST['btn_submit']))
{
	 $old= $_POST['txt_password'];
     $new= $_POST['txt_newpassword'];
	 $repass= $_POST['txt_repassword'];
	 
   $selQry = "select user_password from tbl_user where user_id='".$_SESSION['uid']."'";
   $row=$Con->query($selQry);
   $data=$row->fetch_assoc();
	  if ($data['user_password'] == $old)
	  {
		 if($new == $repass)
			 {
				  $userid = $_SESSION['uid'];
				  $upQry="update tbl_user set  user_password='".$new."'where user_id='".$userid."'";
				  if($Con->query($upQry))
				 {
				  ?>
				   <script>
					 alert("password change sucessfully");
					window.location="Myprofile.php";
					</script>
					  <?php
				  }
			}
		  else
		  {
			echo"new password do not match";  
		  }
	  }
	  else
	  {
		  echo"enter wrong password";
	  }
	 }
  
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>CHANGE-PASSWORD</title>
<style>
table, td, th {
  border: 1px solid black;
  color: black;
}
</style>
</head>

<body>
<h3>CHANGE-PASSWORD</h3>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>old password</td>
      <td><label for="txt_password"></label>
      <input type="password" name="txt_password" id="txt_password" placeholder="ENTER OLD PASSWORD" required="required" /></td>
    </tr>
    <tr>
      <td>New password</td>
      <td><label for="txt_newpassword"></label>
      <input type="password" name="txt_newpassword" id="txt_newpassword" placeholder="ENTER NEW PASSWORD"  required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" /></td>
    </tr>
    <tr>
      <td>Re_type password</td>
      <td><label for="txt_repassword"></label>
      <input type="password" name="txt_repassword" id="txt_repassword"  placeholder="RETYPE NEW PASSWORD"required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"  /></td>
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
