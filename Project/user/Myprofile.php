<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
 $selQry = "select * from tbl_user u
  inner JOIN tbl_place p ON u.place_id = p.place_id inner JOIN tbl_district d ON p.district_id = d.district_id where user_id='".$_SESSION['uid']."'";
  $row=$Con->query($selQry);
  $data=$row->fetch_assoc();
 ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MYPROFILE</title>
</head>

<body>
<h3> My profile <h3>
  
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1" align="center">
 
    <tr>
      <td colspan="2"> <img src="../Assets/Files/user/photo/<?php echo $data['user_photo']; ?>" width="100" height="100"/></td>
    </tr>
    <tr>
      <td>Name</td>
      <td><?php echo $data['user_name']?></td>
    </tr>
    <tr>
      <td>Email</td>
      <td><?php echo $data['user_email']?></td>
    </tr>
    <tr>
      <td>Contact</td>
      <td><?php echo $data['user_contact']?></td>
    </tr>
    <tr>
      <td>Address</td>
      <td><?php echo $data['user_address']?></td>
    </tr>
    <tr>
      <td>District</td>
      <td><?php echo $data['district_name']?></td>
    </tr>
    <tr>
      <td>Place</td>
      <td><?php echo $data['place_name']?></td>
    </tr>
    <tr>
      <td colspan="2"><a href="Editprofile.php">Edit profile</a> <a href="Changepassword.php">Changepassword</a></td>
    </tr>
   
  </table>
</form>
</body>
</html>
<div style="height: 100px;"></div>
<?php
include("Footer.php");
?>