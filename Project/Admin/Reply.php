<?php
$replycontent="";
include("Header.php");
include("../Assets/Connection/Connection.php");
if (isset($_POST["btn_submit"]))
 {
	 $replycontent=$_POST["txt_reply"];
	
	 $upQry="update tbl_complaint set complaint_reply='".$replycontent."', complaint_status=1 where complaint_id='".$_GET["rp"]."'";
	  if($Con->query($upQry))
			{
			  ?>
			   <script>
				 alert("replyed successfully");
				window.location="viewcomplaint.php";
				</script>
				  <?php
			  }
 }
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin reply</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <!DOCTYPE html>
<html>
<head>
    <title>Reply Form</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            padding: 30px;
        }

        table {
            width: 50%;
            margin: 0 auto;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        td {
            padding: 15px;
            font-size: 16px;
            color: #333;
        }

        textarea {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 6px;
            resize: vertical;
        }

        input[type="submit"] {
            background-color: #2980b9;
            color: white;
            border: none;
            padding: 12px 30px;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #1c6690;
        }

        ::placeholder {
            color: #aaa;
        }
    </style>
</head>
<body>

<form method="post" action="">
    <table>
        <tr>
            <td>Reply</td>
            <td>
                <textarea name="txt_reply" id="txt_reply" cols="45" rows="5" placeholder="Enter reply for complaint" required></textarea>
            </td>
        </tr>
        <tr>
            <td colspan="2" align="center">
                <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            </td>
        </tr>
    </table>
</form>

</body>
</html>

</form>
</body>
</html>
<?php
include("Footer.php");
?>