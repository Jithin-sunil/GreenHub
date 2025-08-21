<?php
include("Header.php");
include("../Assets/Connection/Connection.php");
$chargerid="";
$chargername="";
if(isset($_POST['btn_submit'])) 
{
   $chargerid=$_POST['txt_id'];
   $chargername=$_POST['txt_name'];
   
   if($chargerid=="")
    {
       $insQry="insert into tbl_chargertype(charger_type)values('".$chargername."')";
        if($Con->query($insQry))
	 {
	    ?>
		<script>
		alert("CHARGER-TYPE INSERTED");
		window.location="Chargertype.php";
		</script>
		<?php
	}
 }
else
      {
        $upQry="update tbl_chargertype set charger_type='".$chargername."' where chargertype_id='".$chargerid."'";
        if ($Con->query($upQry))
       {
          ?>
           <script>
            alert("Updated");
            window.location="Chargertype.php";
            </script>
            <?php
        }
	 }
}
if (isset($_GET["Did"])) 
	{
		$deleteId=$_GET["Did"];
		$delQry="delete from tbl_chargertype where chargertype_id='".$_GET["Did"]."'";
		if($Con->query($delQry))
	 {
			?>
			<script>
				alert("Deleted");
				window.location="Chargertype.php";
			</script>
			<?php
	    } 
	}
   if (isset($_GET["ed"])) 
	  {
	   $selQry = "select* from tbl_chargertype where chargertype_id='".$_GET["ed"]."'";
	   $row=$Con->query($selQry);
	   $data=$row->fetch_assoc();
	   $chargerid = $data['chargertype_id'];
	   $chargername = $data['charger_type'];
	}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Charger Type</title>
</head>
<body>
<form method="post" action="">
    <input type="hidden" name="txt_id" value="<?php echo $chargerid; ?>"/>
    <style>
  /* Container with light gray background and dark text */
  .container {
    max-width: 600px;
    margin: 2rem auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f5f7fa;  /* Light gray */
    color: #222222;              /* Dark text */
    padding: 1.5rem 2rem;
    border-radius: 10px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
  }

  /* Form styling with white background */
  form {
    background: #ffffff;
    padding: 1.5rem 2rem;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    margin-bottom: 2rem;
  }
  form label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: #222222;
  }
  form input[type="text"] {
    width: 100%;
    padding: 0.6rem 1rem;
    font-size: 1rem;
    border: 1.8px solid #ccc;
    border-radius: 6px;
    transition: border-color 0.3s ease;
  }
  form input[type="text"]:focus {
    border-color: #007BFF;
    outline: none;
  }
  form input[type="submit"] {
    margin-top: 1rem;
    background-color: #007BFF;
    color: white;
    border: none;
    padding: 0.75rem 1.5rem;
    font-size: 1rem;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }
  form input[type="submit"]:hover {
    background-color: #0056b3;
  }

  /* Table styling */
  table {
    width: 100%;
    border-collapse: collapse;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
  }
  th, td {
    padding: 0.75rem 1rem;
    text-align: left;
    background-color: #fefefe; /* Very light off-white */
    color: #222222;
    border-bottom: 1px solid #eaeaea;
  }
  th {
    background-color: #0056b3; /* Darker blue */
    color: #e6eaf1;            /* Off-white text */
    font-weight: 700;
  }
  tr:hover td {
    background-color: #e8f0fe; /* Light blue on hover */
  }

  /* Action buttons */
  .actions a {
    display: inline-block;
    margin-right: 0.75rem;
    padding: 0.35rem 0.8rem;
    border-radius: 5px;
    font-weight: 600;
    text-decoration: none;
    color: #fff;
    transition: background-color 0.3s ease;
  }
  .actions a.edit {
    background-color: #28a745;
  }
  .actions a.edit:hover {
    background-color: #1e7e34;
  }
  .actions a.delete {
    background-color: #dc3545;
  }
  .actions a.delete:hover {
    background-color: #a71d2a;
  }
</style>


<div class="container">
  <form method="POST" action="">
    <label for="txt_name">Charger Type</label>
    <input type="text" name="txt_name" id="txt_name" value="<?php echo htmlspecialchars($chargername); ?>" required/>
    <input type="submit" name="btn_submit" value="Submit" />
  </form>

  <table>
    <thead>
      <tr>
        <th>Sl-No</th>
        <th>Type</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
    <?php
      $s = 0;
      $selQry = "SELECT * FROM tbl_chargertype";
      $row = $Con->query($selQry);
      while($data = $row->fetch_assoc()) {
        $s++;
        ?>
        <tr>
          <td><?php echo $s; ?></td>
          <td><?php echo htmlspecialchars($data['charger_type']); ?></td>
          <td class="actions">
            <a href="Chargertype.php?ed=<?php echo $data['chargertype_id']; ?>" class="edit">Edit</a>
            <a href="Chargertype.php?Did=<?php echo $data['chargertype_id']; ?>" class="delete" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
          </td>
        </tr>
        <?php
      }
    ?>
    </tbody>
  </table>
</div>

</form>
</body>
</html>
<?php
include("Footer.php");
?>
