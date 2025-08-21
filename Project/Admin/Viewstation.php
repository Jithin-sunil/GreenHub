<?php
include("Header.php");
include("../Assets/Connection/Connection.php");
if(isset($_GET["ac"]))
	{
		 $upQry="update tbl_evstation set evstation_status ='1' where evstation_id='".$_GET["ac"]."'";
		 if($Con->query($upQry))
			{
			  ?>
			   <script>
				 alert("acccepted");
				window.location="viewstation.php";
				</script>
				  <?php
			  }
	}
if(isset($_GET["re"]))
	{
		 $upQry="update tbl_evstation set evstation_status ='2' where evstation_id='".$_GET["re"]."'";
		 if($Con->query($upQry))
			{
			  ?>
			   <script>
				 alert("rejected");
				window.location="viewstation.php";
				</script>
				  <?php
			  }
	}
?> 
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Station</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
    <h1><u>Evstation</u></h1>
      <!DOCTYPE html>
<html>
<head>
    <title>EV Station Approval</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
            margin-top: 40px;
            text-transform: uppercase;
        }

        table {
            width: 95%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border-radius: 10px;
            overflow: hidden;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
            color: #333;
        }

        th {
            background-color: #34495e;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tr:hover {
            background-color: #eaf4fd;
        }

        img {
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        td a {
            color: #007bff;
            text-decoration: none;
            margin-right: 8px;
            font-weight: bold;
        }

        td a:hover {
            text-decoration: underline;
        }

        u {
            color: #2c3e50;
        }
    </style>
</head>
<body>

<h2><u>Pending EV Station Requests</u></h2>
<table>
    <tr>
        <th>SL-NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Description</th>
        <th>Photo</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
    </tr>
    <?php
    $p = 0;
    $selQry = "SELECT evstation_id, evstation_name, evstation_email, evstation_contact, evstation_description, evstation_photo, place_name, district_name FROM tbl_evstation ev INNER JOIN tbl_place p ON ev.place_id = p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE evstation_status IS NULL OR evstation_status = '0'";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $p++;
        ?>
        <tr>
            <td><?php echo $p; ?></td>
            <td><?php echo $data['evstation_name']; ?></td>
            <td><?php echo $data['evstation_email']; ?></td>
            <td><?php echo $data['evstation_contact']; ?></td>
            <td><?php echo $data['evstation_description']; ?></td>
            <td><img src="../Assets/Files/evstation/photo/<?php echo $data['evstation_photo']; ?>" width="100" height="100"/></td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td>
                <a href="Viewstation.php?ac=<?php echo $data['evstation_id']; ?>">Accept</a>
                <a href="Viewstation.php?re=<?php echo $data['evstation_id']; ?>">Reject</a>
            </td>
        </tr>
        <?php
    }
    ?>
</table>

<h2><u>Accepted EV Stations</u></h2>
<table>
    <tr>
        <th>SL-NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Description</th>
        <th>Photo</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
    </tr>
    <?php
    $r = 0;
    $selQry = "SELECT evstation_id, evstation_name, evstation_email, evstation_contact, evstation_description, evstation_photo, place_name, district_name FROM tbl_evstation ev INNER JOIN tbl_place p ON ev.place_id = p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE evstation_status = '1'";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $r++;
        ?>
        <tr>
            <td><?php echo $r; ?></td>
            <td><?php echo $data['evstation_name']; ?></td>
            <td><?php echo $data['evstation_email']; ?></td>
            <td><?php echo $data['evstation_contact']; ?></td>
            <td><?php echo $data['evstation_description']; ?></td>
            <td><img src="../Assets/Files/evstation/photo/<?php echo $data['evstation_photo']; ?>" width="100" height="100"/></td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td><a href="Viewstation.php?re=<?php echo $data['evstation_id']; ?>">Reject</a></td>
        </tr>
        <?php
    }
    ?>
</table>

<h2><u>Rejected EV Stations</u></h2>
<table>
    <tr>
        <th>SL-NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Description</th>
        <th>Photo</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
    </tr>
    <?php
    $s = 0;
    $selQry = "SELECT evstation_id, evstation_name, evstation_email, evstation_contact, evstation_description, evstation_photo, place_name, district_name FROM tbl_evstation ev INNER JOIN tbl_place p ON ev.place_id = p.place_id INNER JOIN tbl_district d ON p.district_id = d.district_id WHERE evstation_status = '2'";
    $row = $Con->query($selQry);
    while ($data = $row->fetch_assoc()) {
        $s++;
        ?>
        <tr>
            <td><?php echo $s; ?></td>
            <td><?php echo $data['evstation_name']; ?></td>
            <td><?php echo $data['evstation_email']; ?></td>
            <td><?php echo $data['evstation_contact']; ?></td>
            <td><?php echo $data['evstation_description']; ?></td>
            <td><img src="../Assets/Files/evstation/photo/<?php echo $data['evstation_photo']; ?>" width="100" height="100"/></td>
            <td><?php echo $data['district_name']; ?></td>
            <td><?php echo $data['place_name']; ?></td>
            <td><a href="Viewstation.php?ac=<?php echo $data['evstation_id']; ?>">Accept</a></td>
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