<?php
ob_start();
include("Header.php");
include("../Assets/Connection/Connection.php");
$disid="";
$placename="";
$placeid="";
$id="";
if(isset($_POST["btn_submit"])) {
    $district = $_POST["seldis"];
    $place = $_POST["txt_place"];
  $id=$_POST['txt_id'];
  
  if($id=="")
  {
  $insQry = "insert into tbl_place(district_id,place_name) values('".$district."','".$place."')";
  echo $insQry;

    if($Con->query($insQry))
    {
      ?>
       <script>
       alert("PLACE INSERTED SUCESSFULLY");
      window.location="Place.php";
      </script>
        <?php
      }
      }  
  else
  {
  $upQry="update tbl_place set district_id='".$district."',place_name='".$place."' where place_id='".$id."'";
  if($Con->query($upQry))
    {
      ?>
      <script>
      alert("updated")
      window.location="Place.php";
      </script>
      <?php
      
      
      }
  }
    
}
            
  if(isset($_GET["Did"]))
  {
    $delQry="delete from tbl_place where place_id='".$_GET["Did"]."'";
    if($Con->query($delQry))
    {
    ?>
      <script>
      alert("deleted")
      window.location="Place.php";
      </script>
      <?php
    }
  }
  if(isset($_GET["ed"]))
  {
    $selQry="select * from tbl_place where place_id='".$_GET["ed"]."'";
    $row=$Con->query($selQry);
    $data=$row->fetch_assoc();
    $placeid= $data['place_id'];
    $disid= $data['district_id'];
    $placename=$data['place_name'];
    
  }
  ?> 
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Places</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
   <tr>
  <td>District</td>
  <td>
    <label for="sel_district"></label>
    <select name="seldis" id="sel_district" required>
      <option value="">--select--</option>
      <?php
      $selQry = "select * from tbl_district";
      $row = $Con->query($selQry);
      while($data = $row->fetch_assoc()) {
      ?>
        <option 
          value="<?php echo $data['district_id']; ?>" 
          <?php if($disid == $data['district_id']) echo "selected"; ?>>
          <?php echo $data['district_name']; ?>
        </option>
      <?php } ?>
    </select>
  </td>
</tr>
    <tr>
      <td>Place</td>
      <td><label for="txt_place"></label>
      <input name="txt_id" type="hidden" value="<?php echo $placeid ?>"/>
      <input type="text"  name="txt_place" id="txt_place" value="<?php echo $placename?>" placeholder="enter your place"required/></td>
    </tr>
    <tr>
      <td colspan="2"><input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      &nbsp;
      <input type="reset" name="btn_reset" id="btn_reset" value="reset" /></td>
    </tr>
  </table>
  <p>&nbsp;</p>
  <table width="200" border="1">
  <tr>
    <td>ID</td>
    <td>DISTRICT</td>
    <td>PLACE</td>
    <td>ACTION</td>
  </tr>
  <tr>
  <?php
  $t=0;
  $selQry="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id";
  $row=$Con->query($selQry);
  while($data=$row->fetch_assoc())
  {
    $t++;
    ?>
    <td><?php echo $t ?></td>
    <td><?php echo $data['district_name']?></td>
    <td><?php echo $data['place_name']?></td>
    <td><a href="Place.php?Did=<?php echo $data['place_id']?>">Delete</a>
         <a href="Place.php?ed=<?php echo $data['place_id']?>">Edit</a></td>
  </tr>
  <?php 
  }
  ?>
</table>
</form>
</body>
</html>
<?php
include("Footer.php");
?>