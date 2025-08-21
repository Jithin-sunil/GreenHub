<?php
$chargertype="";
$evstation_id="";
$slotfrom="";
$slotto="";
$count="";
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
if (isset($_SESSION['eid'])) 
{
    $evstation_id = $_SESSION['eid'];
} 
if (isset($_POST["btn_submit"]))
 {
	 $slotfrom=$_POST['txt_from'];
	 $slotto=$_POST['txt_to'];
	$chargertype = $_POST["sel_charger"];
  $count=$_POST["txt_count"];

	
		$insQry="insert into tbl_slot (slot_fromtime,slot_totime,chargertype_id,evstation_id,slot_count) values ('".$slotfrom."','".$slotto."','".$chargertype."','".$evstation_id."','".$count."')";
		if($Con->query($insQry))
				{
					?>
				   <script>
					 alert("SLOT TIME ENTRED SUCESSFULLY");
				  
					window.location="slot.php";
					</script>
					  <?php
				  
		 } 
 }
 ?>



<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>SLOT-REGISTRATION</title>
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
      <td>Slot-fromtime</td>
      <td><label for="txt_from"></label>
      <input type="time" name="txt_from" id="txt_from" required/></td>
      
    </tr>
    <tr>
      <td>Slot-totime</td>
      <td><label for="txt_to"></label>
      <input type="time" name="txt_to" id="txt_to" required/></td>
    </tr>
     <td>ENTER UNIT </td>
          <td><input name="txt_count" type="number"  placeholder="enter your unit "required /></td></td>
    </tr>
      <tr>
       <td> charger-Type</td>
      <td><label for="sel_charger"></label>
        <select name="sel_charger"  required="required">
        <option>--select--</option>
        <?php 
			$selQry="select * from tbl_chargertype";
			$row=$Con->query($selQry);
			while($data=$row->fetch_assoc())
			{
				?>
				<option <?php if($chargertype==$data['chargertype_id'])
				 {
						   echo "selected";
					   }
					   ?>
				   value="<?php echo $data['chargertype_id']?>"><?php echo $data['charger_type']?></option>
					   <?php
				   }
				   ?>

          </select>
          </tr>
          <tr>
         
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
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
