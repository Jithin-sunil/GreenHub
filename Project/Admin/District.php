<?php
include("Header.php");
 include("../Assets/Connection/Connection.php");
 
	$districtid="";
	$districtname="";
if(isset($_POST["btn_submit"]))
 {
	 $district=$_POST['txt_district'];
	 $districtid=$_POST['txt_id'];
	 if($districtid == "")
	 {
		 $insQry="insert into tbl_district(district_name)values('".$district."')";
		 if($Con->query($insQry))
		 {
			 ?>
			 <script>
			 alert("DISTRICT NAME REGISTRED SUCESSFULLY");
			 window.location="District.php";
			 </script>
			 <?php
		 }
	 }
	 else
	 {
		 $upQry="update tbl_district set district_name='".$district."' where district_id='". $districtid."'";
		 if($Con->query($upQry))
		 {
			 ?>
			 <script>
			 alert("Updated");
			 window.location="District.php";
			 </script>
			 <?php
		 }
 }
 }
 if(isset($_GET["Did"]))
 {
	 $DelQry="delete from tbl_district where district_id='".$_GET['Did']."'";
	 if($Con->query($DelQry))
	 {
		 ?>
         <script>
		 alert("deleted");
		 window.location="District.php";
		 </script>
     <?php 
	 }
 }
 if(isset($_GET['Eid']))
 {
	 $selQry="select * from tbl_district where district_id='".$_GET['Eid']."'";
	 $row=$Con->query($selQry);
	 $data=$row->fetch_assoc();
	 $districtid=$data['district_id'];
	 $districtname=$data['district_name'];
 }
 ?>
 <!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<!DOCTYPE html>
<html lang="en">
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
<title>District</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h1>District</h1>
  <table  class="table table-bordered table-hover" >
    <tr>
      <td>District Name</td>
      <td><label for="txt_district"></label>
      <input type="hidden" name="txt_id" id="txt_id" value="<?php echo $districtid ?>"/>
      <input type="text" class="form-control" name="txt_district" id="txt_district"  placeholder="ENTER DISTRICT-NAME"value="<?php echo $districtname ?>" required /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Add" class="btn btn-outline-primary"/>
      </div></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
    <tr>
      <td>Sl No</td>
      <td>District Name</td>
      <td>Action</td>
    </tr>
    <?php
	$i=0;
	$selQry="Select * from tbl_district";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$i++;
		?>
    <tr>
      <td><?php echo $i ?></td>
      <td><?php echo $data['district_name']?></td>
      <td>
      <a href="District.php?Did=<?php echo $data['district_id']?>">Delete</a> &nbsp;<a href="District.php?Eid=<?php echo $data['district_id']?>">Edit</a>
      </td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>
<?php
include("Footer.php");
?>