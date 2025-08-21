<?php
$first = "";
$last = "";
$name = "";
$tot = 0;
$percentage = 0;
$rollno = "";
$grade = "";
$dept = "";
$gender = "";
$address = "";
$mark1 = 0;
$mark2 = 0;
$mark3 = 0;
if (isset($_POST['btn_submit']))
{
    $first = $_POST['first'];
    $last = $_POST['last'];
    $name = "$first" . "$last";
	$rollno = $_POST['rollno'];
	$gender=$_POST['rb_gender'];
	$dept=$_POST['sel_dept'];
	$address=$_POST['txt_address'];
		$mark1=$_POST['txt_mark1'];
	    $mark2=$_POST['txt_mark2'];
	    $mark3=$_POST['txt_mark3'];
	$tot=$mark1+$mark2+$mark3;
    $percentage=($tot/300)*100;
	if ($percentage >= 90) {
    $grade = "A+";
  } elseif ($percentage >= 80) {
    $grade = "A";
  } elseif ($percentage >= 70) {
    $grade = "B+";
  } elseif ($percentage >= 60) {
    $grade = "B";
  } elseif ($percentage >= 50) {
    $grade = "C";
  } elseif ($percentage >= 40) {
    $grade = "D";
 } else {
    $grade = "F";
 }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>project</title>
</head>

<body>
<form id="form1" name="form1" method="POST" action="">
  <table width="200" border="1">
    <tr>
      <td ><p>Firstname </p></td>
      <td> <input type="text" name="first" id="first" /></td>
    </tr>
    <tr>
      <td><p>Lastname</p></td>
      <td> <input type="text" name="last" id="last" /></td>
    </tr>
    <tr>
      <td><p>Rollno</p></td>
      <td><input type="text" name="rollno" id="rollno" /></td>
    </tr>
    <tr>
      <td><p>Gender</p></td>
    <td>
    <input type="radio" name="rb_gender" value="Male">Male
   <input type="radio" name="rb_gender" value="Female">Female
   </td>
   </tr>
    <tr>
      <td>Dept</td>
      <td>
       <select name="sel_dept">
       <option>---select---</option>
        <option value="BCA">Bachelor of Computer Application</option>
       <option value="MCA">Master of Computer Application</option>
       </select>   </td>
    </tr>
    <tr>
      <td><p>Address</p></td>
      <td><textarea name="txt_address" cols="" rows=""></textarea>
  </td>
    </tr>
    <tr>
      <td><p>Mark1</p></td>
      <td><input type="text" name="txt_mark1" id="mark1.txt4" />
      <</td>
    </tr>
    <tr>
      <td><p>Mark2</p></td>
      <td><input type="text" name="txt_mark2" id="mark2.txt5" />
    </tr>
    <tr>
      <td><p>Mark3</p></td>
      <td><label for="mark3.txt"></label>
      <input type="text" name="txt_mark3" id="mark3.txt6" />
   </td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" value="btn_Submit" />
        <input type="reset" name="reset.btn" value="Reset" />
        
      </div></td>
    </tr>
  </table>
  <table width="350" border="1">
  <tr>
    <td><table width="350" border="1">
      <tr>
        <td width="153" height="44">name</td>
        <td width="181"><?php echo $name ?></td>
      </tr>
      <tr>
        <td><p>Rollno</p></td>
        <td><?php echo $rollno ?></td>
      </tr>
      <tr>
        <td><p>Gender</p></td>
        <td><?php echo $gender ?></td>
      </tr>
      <tr>
        <td><p>Department</p></td>
        <td><?php echo $dept ?></td>
      </tr>
      <tr>
        <td><p>Address</p></td>
        <td><?php echo $address ?></td>
      </tr>
      <tr>
        <td><p>TotalMark</p></td>
        <td><?php echo $tot ?></td>
      </tr>
      <tr>
        <td><p>Percentage</p></td>
        <td><?php echo $percentage ?></td>
      </tr>
      <tr>
        <td><p>Grade</p></td>
        <td><?php echo $grade ?></td>
      </tr>
    </table></td>
  </tr>
  </table>
</form>
</body>
</html>