<?php
$feedback="";
include("../Assets/Connection/Connection.php");
session_start();
include("Header.php");
if (isset($_SESSION['uid'])) 
{
    $user_id = $_SESSION['uid'];
} 

if (isset($_POST["btn_submit"])) {
	$feedback=$_POST["txt_feedback"];
	$insQry="insert into tbl_feedback(feedback_content,user_id) value ('".$feedback."','".$user_id."')";
	if($Con->query($insQry))
        {
          ?>
           <script>
          alert("feedback entered successfully");
        window.location="Feedback.php";
          </script>
            <?php
          
     }
	 
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>user-Feedback</title>
<style>
table, td, th {
  border: 1px solid black;
  color: black;
}
</style>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
<table width="200" border="1" align="center" >
  <tr>
    <td>Content</td>
    <td><label for="txt_feedback"></label>
    <textarea name="txt_feedback" id="txt_feedback" cols="45"  placeholder="Enter-Feedback"rows="5" required></textarea></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center">
      <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
    </div></td>
  </tr>
</table>
<p>&nbsp;</p>
<table width="200" border="1" align="center">
  <tr>
    <td>SL-NO</td>
    <td>Feed Back</td>
  </tr>
   <?php
  $r=0;
  $selQry="select * from tbl_feedback where user_id = '".$user_id."' ";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
	  $r++;
	  ?>
  <tr>
    <td><?php echo $r ?></td>
    <td><?php echo $data['feedback_content'] ?></td>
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
