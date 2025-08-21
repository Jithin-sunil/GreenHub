<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");

 $selQry = "select * from tbl_evstation u
  inner JOIN tbl_place p ON u.place_id = p.place_id inner JOIN tbl_district d ON p.district_id = d.district_id where evstation_id='".$_SESSION['eid']."'";
  $row=$Con->query($selQry);
  $data=$row->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Evstation profile</title>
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
    <td colspan="2"> <img src="../Assets/Files/Evstation/photo/<?php echo $data['evstation_photo']; ?>" width="100" height="100"/></td>
    </tr>
  <tr>
    <td>Name</td>
    <td><?php echo $data['evstation_name']?></td>
  </tr>
  <tr>
    <td>Contact</td>
    <td><?php echo $data['evstation_contact']?></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><?php echo $data['evstation_email']?></td>
  </tr>
  <tr>
    <td>Description</td>
    <td><?php echo $data['evstation_description']?></td>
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
      <td colspan="2"><a href="editprofileev.php">Edit profile</a> <a href="changepassev.php">Change password</a></td>
    </tr>
</table>

</form>
</body>
</html>
<div style="height: 100px;"></div>
<?php
 include("Footer.php");
  ?>
