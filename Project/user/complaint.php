<?php
$complaintcontent = "";
$complainttitle   = "";
$complaintid      = "";

include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
if (isset($_SESSION['uid'])) 
{
    $user_id = $_SESSION['uid'];
} 
if (isset($_POST["btn_submit"])) {
    $complaintid      = $_POST["txt_id"];
    $complainttitle   = $_POST["txt_titile"];
    $complaintcontent = $_POST["txt_content"];

	 
 if($complaintid=="")
  {
   echo  $insQry = "INSERT INTO tbl_complaint (complaint_title, complaint_content, complaint_date, user_id) 
               VALUES ('".$complainttitle."', '".$complaintcontent."',CURDATE(), '".$user_id."')";
			   	if($Con->query($insQry))
				{
					?>
				   <script>
					alert("COMPLAINT REGISTRED SUCESSFULLY");
				  
				window.location="complaint.php";
					</script>
					  <?php
				  
		 }
}
else
{
 
	$upQry="update tbl_complaint set complaint_content='".$complaintcontent."',complaint_title='".$complainttitle."' where complaint_id='".$complaintid."'";

	if($Con->query($upQry))
		{
			?>
			<script>
			alert("updated")
			window.location="complaint.php";
			</script>
			<?php
	  	}
	}	
	
}
if(isset($_GET["Did"]))
	{
		$delQry="delete from tbl_complaint where complaint_id='".$_GET["Did"]."'";
		if($Con->query($delQry))
		{
		?>
			<script>
			alert("deleted")
			window.location="complaint.php";
			</script>
			<?php
		}
	}
	
	if(isset($_GET["ed"]))
	{
		$selQry="select * from tbl_complaint where  complaint_id='".$_GET["ed"]."'";
		$row=$Con->query($selQry);
		$data=$row->fetch_assoc();
		$complaintid =$data['complaint_id'];
        $complainttitle=$data['complaint_title'];
        $complaintcontent=$data['complaint_content'];


	}
	?> 	  
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>USER-COMPLAINTS</title>
<style>
table, td, th {
  border: 1px solid black;
  color: black;
}
</style>
</head>

<body>
<h3>User complaints </h3>
<form id="form1" name="form1" method="post" action="">
  <p>&nbsp;</p>
  <table width="200" border="1" align="center">
    <tr>
      <td>Titile</td>
      <td><label for="txt_titile"></label>
      <input type="hidden" name="txt_id" value="<?php echo $complaintid ?>" />
      <input type="text" name="txt_titile" id="txt_titile"  placeholder="TITILE OF COMPLAINT"value="<?php echo $complainttitle ?>" required /></td>
    </tr>
    <tr>
      <td>Content</td>
      <td><label for="txt_content"></label>
      <textarea name="txt_content" id="txt_content" cols="45" rows="5" required  ><?php echo $complaintcontent ?></textarea>
      </td>
    </tr>
     <tr>
      <td colspan="2" align="center"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1" align="center">
  <tr>
    <td>SI NO</td>
    <td>Title</td>
    <td>Content</td>
    <td>Date</td>
    <td>Reply</td>
    <td>Action</td>
  </tr>
   <?php
  $r=0;
  $selQry="select * from tbl_complaint where user_id = '".$user_id."'";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
	  $r++;
	  ?>
    
      
  
  <tr>
    <td><?php echo $r ?></td>
    <td><?php echo $data['complaint_title'] ?></td>
    <td><?php echo $data['complaint_content'] ?></td>
    <td><?php echo $data['complaint_date']?></td>
    <td><?php echo $data['complaint_reply']?></td>
    <td><a href="complaint.php?Did=<?php echo $data['complaint_id']?>">Delete</a>
         <a href="complaint.php?ed=<?php echo $data['complaint_id']?>">Edit</a></td>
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