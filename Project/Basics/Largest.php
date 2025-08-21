<?php
$lar="";
$small="";
if(isset($_POST['btn_submit']))
{
	$num1=$_POST['txt_num1'];
	$num2=$_POST['txt_num2'];
	
	    if ($num1 > $num2) 
		{
            $lar = "The larger number is: $num1";
			$small="the number is small: $num2";
        } 
       else 
	   {
       $lar="the largest number is : $num2";
	   $small="the smallest number is :$num1";
	   
       }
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
  <table width="200" border="1">
    <tr>
      <td width="136"><p>number</p></td>
      <td width="48"><label for="txt_num1"></label>
      <input type="text" name="txt_num1" id="txt_num1" /></td>
    </tr>
    <tr>
      <td>number2</td>
      <td><label for="txt_num2"></label>
      <input type="text" name="txt_num2" id="txt_num2" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
    <tr>
      <td>Largest</td>
      <td><?php echo $lar ?></td>
    </tr>
    <tr>
      <td>Smallest</td>
      <td><?php echo $small ?>;</td>
    </tr>
  </table>
</form>
</body>
</html>