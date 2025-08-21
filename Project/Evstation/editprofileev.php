<?php
$evid="";
$evname="";
$evemail="";
$evcontact="";
$evdescribtion="";
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
	$selQry="select*from tbl_evstation where evstation_id='".$_SESSION['eid']."'";
	$row=$Con->query($selQry);
	  $data=$row->fetch_assoc(); 
	   $evid= $data['evstation_id'];
	   $evname= $data['evstation_name'];
	   $evemail= $data['evstation_email'];
	   $evcontact= $data['evstation_contact'];
	   $evdescribtion= $data['evstation_description'];

if(isset($_POST['btn_submit'])) 
		{
			  $name = $_POST['txt_name'];
			  $email = $_POST['txt_email'];
			  $contact= $_POST['txt_contact'];
			  $description= $_POST['txt_address'];
			 $upQry="update tbl_evstation set  evstation_name='".$name."',evstation_email='".$email."',evstation_contact='".$contact."',evstation_description='".$description."' where evstation_id='".$evid."'";
				 if($Con->query($upQry))
				{
				  ?>
				   <script>
					 alert("UPDATE SUCESSFULLY");
					window.location="evprofile.php";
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
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
      <input type="text" name="txt_name" id="txt_name" required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" minlength="3"  value="<?php  echo $evname ?>"/></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email" name="txt_email" id="txt_email" required value="<?php echo $evemail ?>"/></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><label for="txt_contact"></label>
      <input type="text" name="txt_contact" id="txt_contact"  required pattern="[6-9]{1}[0-9]{9}" 
                title="Phone number with 6-9 and remaing 9 digit with 0-9" maxlength="10" value="<?php echo $evcontact ?>" /></td>
    </tr>
    <tr>
      <td>Description</td>
      <td><label for="txt_address"></label>
      <input type="text" name="txt_address" id="txt_address" required value="<?php  echo $evdescribtion ?>" /></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input name="btn_submit" type="submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>
<div style="height: 100px;"></div>
<?php 
include("Footer.php");
 ?>
