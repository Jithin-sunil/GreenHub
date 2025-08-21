<?php
$categoryid="";
$categoryname="";
include("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit'])) {
  $dis=$_POST['txt_Cat'];
  $categoryid=$_POST['txt_id'];
  if($categoryid == "")
  {
	  $insQry="insert into tbl_category(category_name)values('".$dis."')";
	  if($Con->query($insQry))
	  {
		  ?>
			  <script>
		  alert("inserted");
		window.location="Catgory.php";
		</script>
		  <?php
	  }
  }
  else
  {
	 echo  $upQry="update tbl_category set category_name='".$dis."' where category_id='".$categoryid."'";
	  if($Con->query($upQry))
	  {
		  ?>
          <script>
		  alert("updated");
		  window.location="catgory.php";
		  </script>
          <?php 
	  
 	 }
  }
}
if(isset($_GET["Did"]))
{
	$delQry="delete from tbl_category where category_id='".$_GET["Did"]."'";
	if($Con->query($delQry))
	{
	?>
		<script>
		alert("deleted")
		window.location="catgory.php";
		</script>
		<?php
	}
}
if(isset($_GET["ed"]))
{
	$selQry="select * from tbl_category where category_id='".$_GET["ed"]."'";
		
		$row=($Con->query($selQry));
		$data=$row->fetch_assoc();
		$categoryid=$data['category_id'];
		$categoryname=$data['category_name'];
        
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<h3>Category</h3>
<table width="200" border="1">
  <tr>
    <td>Category Name</td>
   <td>
     <label for="txt_Cat"></label>
     <input name="txt_id" type="hidden" value="<?php echo $categoryid ?>" />
    
     <input type="text" name="txt_Cat" id="txt_Cat" value="<?php echo $categoryname?>" />
  </td>
  </tr>
  <tr>
    <td colspan="2"><div align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
    </div></td>
    </tr>
</table>

<br />
<br />
<table width="267" border="1">
  <tr>
    <td width="113">Category id</td>
    <td width="138">Category name</td>
    <td width="130">Action</td>
  </tr>
  <?php
  $s=0;
  $selQry="select * from tbl_category";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
  $s++;  
    ?>
  <tr>
    <td><?php echo $s ?></td>
    <td> <?php echo $data['category_name']?></td>
    <td><a href="Catgory.php ?Did=<?php echo $data['category_id']?>">delete</a>
    <a href="Catgory.php?ed=<?php echo $data['category_id']?>">edit</a>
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