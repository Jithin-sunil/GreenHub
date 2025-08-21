<?php

include("../Assets/Connection/Connection.php");

session_start();

include("Header.php");
if (isset($_SESSION['uid'])) 
{
    $user_id = $_SESSION['uid'];
} 
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>FEEDBACK-VIEW</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <!DOCTYPE html>
<html>
<head>
    <title>User Feedback</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f7fa;
            padding: 30px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }

        table {
            width: 80%;
            margin: 0 auto;
            border-collapse: collapse;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 14px 20px;
            text-align: left;
        }

        th {
            background-color: #2c3e50;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e1f5fe;
        }

        td {
            color: #333;
        }
    </style>
</head>
<body>

<h2>User Feedback</h2>

<table>
    <tr>
        <th>SI-NO</th>
        <th>User Name</th>
        <th>Feedback</th>
    </tr>
    <?php
    $p = 0;
    $selQry = "SELECT * FROM tbl_feedback f INNER JOIN tbl_user u ON f.user_id = u.user_id";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $p++;
        ?>
        <tr>
            <td><?php echo $p ?></td>
            <td><?php echo htmlspecialchars($data['user_name']) ?></td>
            <td><?php echo htmlspecialchars($data['feedback_content']) ?></td>
        </tr>
        <?php
    }
    ?>
</table>

</body>
</html>

</form>
</body>
</html>
<?php
include("Footer.php");
?>