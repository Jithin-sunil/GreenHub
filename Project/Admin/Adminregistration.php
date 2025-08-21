<?php
$adminid="";
$adminname="";
$adminemail="";
include("../Assets/Connection/Connection.php");
if(isset($_POST['btn_submit'])) {
    $name = $_POST['txt_name'];
    $email = $_POST['txt_email'];
    $password = $_POST['txt_pass'];
	$adminid=$_POST['txt_id'];
	$insQry = "INSERT INTO tbl_admin(admin_name, admin_email,admin_password) VALUES ('".$name."', '".$email."', '".$password."')";
		if($Con->query($insQry))
		{
		  ?>
		   <script>
			 alert("REGISTRATION SUCESSFULL");
			window.location="Adminregistration.php";
			</script>
			  <?php
		  }
		}
	?> 
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin Registraion</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h3>Admin Registration</h3>
  <table width="200" border="1">
    <tr>
      <td>Name</td>
      <td><label for="txt_name"></label>
        <input name="txt_id" type="hidden" value="<?php echo $adminid ?>" />
      <input type="text" name="txt_name" id="txt_name"  minlength="5" placeholder="ENTER FULLNAME" required title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$" value="<?php echo $adminname?>" /></td>
    
    </tr>
    <tr>
      <td>Email</td>
      <td><label for="txt_email"></label>
      <input type="email"  name="txt_email" id="txt_email" required  value="<?php echo $adminemail?> "/></td>
    </tr>
    <tr>
      <td>Password</td>
      <td><label for="txt_pass"></label>
      <input type="password" name="txt_pass" id="txt_pass" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  <br />
  <br />
  <table width="364" border="1">
    <tr>
    <td width="108">SLNO</td>
      <td width="121">Name</td>
      <td width="113">Email</td>
    </tr>
    <?php
  $p=0;
  
  $selQry="select*from tbl_admin";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
    $p++;  
    ?>
    <tr>
      <td><?php echo $p ?></td>
      <td><?php echo $data['admin_name']?></td>
      <td><?php echo $data['admin_email']?></td>
    </tr>
    <?php
  }
  ?>
  </table>
</form>
</body>
</html>