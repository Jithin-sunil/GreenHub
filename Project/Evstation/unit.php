<?php 
$chargerid="";
$bookingamount="";
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
if (isset($_SESSION['uid'])) 
{
    $user_id = $_SESSION['uid'];
} 


if (isset($_POST["btn_submit"])){
	
 $bookingunit = $_POST["txt_UNIT"];
 
 
 $selQry="select *  from tbl_booking b inner join tbl_charger c on b.charger_id=c.charger_id  where booking_id='".$_GET['Bid']."'";
	$row=$Con->query($selQry);
	$data=$row->fetch_assoc();
	$charger_amount=$data['charger_amount'];
	  
	$bookingamount=($charger_amount*$bookingunit);
 
  
   $upQry="update tbl_booking set  booking_unit='".$bookingunit."',booking_amount='".$bookingamount."', booking_status ='1' where booking_id='".$_GET['Bid']."'";
    if($Con->query($upQry))
   
 {
					?>
				   <script>
					 alert("unit enteredsucessfully");
				  
					window.location="viewbooking.php";
					</script>
					  <?php
				  
		 } 
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Unit enter</title>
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
     <td>UNIT OF CHARGE</td>
      <td><input name="txt_UNIT" type="number"  placeholder="enter unit of charge required"required /></td>
    </tr>
    <tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>
</body>
</html>
<div style="height: 100px;"></div>
<?php 
include("Footer.php");
 ?>
