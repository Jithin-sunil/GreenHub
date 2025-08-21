<?php
$chargeramount="";
$chargertype="";
$chargerid="";
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
if (isset($_SESSION['eid']))
{
 $evstation_id=	$_SESSION['eid'];
}
if (isset($_POST["btn_submit"]))
 {
    $chargertype = $_POST["sel_charger"];
    $chargeramount = $_POST["txt_amount"];
	$chargerid = $_POST["txt_id"];
	if($chargerid=="")
	{
		
		$insQry="insert into tbl_charger (chargertype_id,charger_amount,evstation_id) values ('".$chargertype."','".$chargeramount."','".$evstation_id."')" ;
		if($Con->query($insQry))
				{
					?>
				   <script>
					 alert(" Amount-inserted");
				  
					window.location="charger.php";
					</script>
					  <?php
				  
		 }
	 }
 else
 {
	 
	$upQry="update tbl_charger set chargertype_id='".$chargertype."',charger_amount='".$chargeramount."' where charger_id='".$chargerid."'";
	if($Con->query($upQry))
		{
			?>
			<script>
			alert("updated")
			window.location="charger.php";
			</script>
			<?php
	  	}
	}
		
	 
 }
 		  
	if(isset($_GET["Did"]))
	{
		$delQry="delete from tbl_charger where charger_id='".$_GET["Did"]."'";
		if($Con->query($delQry))
		{
		?>
			<script>
			alert("deleted")
			window.location="charger.php";
			</script>
			<?php
		}
	}
	
	if(isset($_GET["ed"]))
	{
		$selQry="select * from tbl_charger where  charger_id='".$_GET["ed"]."'";
		$row=$Con->query($selQry);
		$data=$row->fetch_assoc();
		$chargertype= $data['chargertype_id'];
		$chargerid= $data['charger_id'];
		$chargeramount=$data['charger_amount'];
		
	}
	?> 	  

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>CHARGER_AMOUNTSTATIONS</title>
<style>
table, td, th {
  border: 1px solid black;
  color: black;
}
</style>
</head>

<body>
<h3>station-charger </h3>
<h3>Amount for one unit of charge  is given</h3>
<form id="form1" name="form1" method="post" action="">
  <p>&nbsp;</p>
  <table width="200" border="1" align="center">
    <tr>
      <td> charger-Type</td>
      <td><label for="sel_charger"></label>
        <select name="sel_charger"  required="required">
        <option value="">--select--</option>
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
           
      </td>
    </tr>
    <tr>
      <td>Amount</td>
      <td><label for="txt_amount"></label>
      <input type="hidden" name="txt_id" value="<?php echo $chargerid ?>" />
      <input type="number" name="txt_amount" id="txt_amount" placeholder="ENTER THE AMOUNT" required value="<?php echo $chargeramount ?>" />

    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1" align="center">
    <tr>
      <td width="67">SI NO</td>
      <td width="19">Type</td>
      <td width="43">Amount</td>
      <td width="43">Action</td>
    </tr>
    <tr>
      <?php
  $r=0;
  $selQry="select * from tbl_charger p inner join tbl_chargertype d on p.chargertype_id=d.chargertype_id where evstation_id='".$evstation_id."' ";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
	  $r++;
	  ?>
      <td><?php echo $r ?></td>
      <td><?php echo $data['charger_type'] ?></td>
      <td><?php echo $data['charger_amount']?></td>
      <td><a href="charger.php?Did=<?php echo $data['charger_id']?>">delete</a>
         <a href="charger.php?ed=<?php echo $data['charger_id']?>">edit</a></td>
  </tr>
   <?php 
  }
  ?>
  </table>
</form>

</body>
</html>
<div style="height: 100px;"></div>
<?php
 include("Footer.php");
  ?>
