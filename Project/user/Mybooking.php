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
<title>MYBOOKINGS</title>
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
      <td>SL-NO</td>
      <td>EV-STATION</td>
      <td>TO-DATE</td>
      <td>booking-date</td>
      <td>CHAGERTYPE</td>
      <td>STATUS</td>
      <td>PAYMENT</td>
    </tr>
     <?php
      $p=0;
 $selQry = "
    SELECT *
    FROM tbl_booking u
    INNER JOIN tbl_slot p ON u.slot_id = p.slot_id
    INNER JOIN tbl_chargertype d ON p.chargertype_id = d.chargertype_id
    INNER JOIN tbl_evstation v ON p.evstation_id = v.evstation_id
    WHERE u.user_id = '".$user_id."'
";

 
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
        $p++;  
        ?>
    <tr>
      <td><?php echo $p ?></td>
      <td><?php echo $data['evstation_name']?></td>
      <td><?php echo $data['booking_todate']?></td>
      <td><?php echo $data['booking_date']?></td>
      <td><?php echo $data['charger_type']?></td>
      <td>AMOUNT =<?php echo $data['booking_amount']?> <br />
          UNIT REQUIRED=<?php echo $data['booking_unit']?></td>
          
      <td>
      
      <?php 
       if($data["booking_status"]==1)
        {
			?>
             <a href="Payment.php?pid=<?php echo $data['booking_id']?>">pay-now</a>
             <?php
			
        }
        
  
elseif ($data["booking_status"] == 2) {
    echo "Payment completed<br>";
    ?>
    <a href="Rating.php?cid=<?php echo $data['evstation_id']; ?>">rating</a>
    <?php
}
	 else
	 {
		 echo"waiting ";
       
	 }
	 ?>
    </tr>

      <?php 
  }
  ?>
  </table>
</form>
</body>
</html>
<div style="height: 100px;"></div>
<?php include("Footer.php"); ?>
<?php
include("Footer.php");
?>
