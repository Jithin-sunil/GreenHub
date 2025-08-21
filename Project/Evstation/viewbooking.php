<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
if (isset($_SESSION['uid'])) 
{
    $user_id = $_SESSION['uid'];
} 

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>VIEW-BOOKINGS</title>
<style>
table, td, th {
  border: 1px solid black;
  color: black;
}
</style>
</head>

<body>
<table width="200" border="1" align="center">
  <tr>
    <td>Sl No</td>
    <td>User details</td>
    <td>TO-DATE</td>
    <td>Booking-Date</td>
    
    <td>Charger Type</td>
    <td>Action</td>
  </tr>
   <?php
      $p=0;
      $selQry="select * from tbl_booking u inner JOIN tbl_slot p ON u.slot_id = p.slot_id inner JOIN tbl_chargertype d ON p.chargertype_id = d.chargertype_id inner join tbl_user us ON u.user_id = us.user_id   WHERE p.evstation_id='".$_SESSION['eid']."' ";
	  
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
        $p++;  
        ?>
  <tr>
    <td><?php echo $p ?></td>
    <td><?php echo $data['user_name']?></td>
    <td><?php echo $data['booking_todate']?></td>
    <td><?php echo $data['booking_date']?></td>
        <td><?php echo $data['charger_type']?></td>
  <td> 
  <?php 
       if($data["booking_status"]==0)
        {
			?>
             <a href="unit.php?Bid=<?php echo $data['booking_id']?>">unit</a>
             <?php
        }
        
  else
     {
		 ?>
          AMOUNT =<?php echo $data['booking_amount']?> <br />
          UNIT REQUIRED=<?php echo $data['booking_unit']?>
          <?php
     }
	 ?>
     </td>
  </tr>
  <?php
      }
      ?>
  
</table>
</body>
</html>
<div style="height: 100px;"></div>
<?php 
include("Footer.php");
 ?>
