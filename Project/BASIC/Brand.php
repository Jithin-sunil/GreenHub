		<?php
        $name="";
        $brandid="";
        $brandname="";
        include("../Assets/Connection/Connection.php");
       
if(isset($_POST['btn_submit']))
{
                $name=$_POST['txt_name'];
                $brandid=$_POST['txt_id'];
				if($brandid == "")
     			{
                $insQry="insert into  tbl_brand (brand_name)VALUES('$name')";
        if($Con->query($insQry))
                    {
                        ?>
                        <script>
                        alert("insert sucessfully");
                        window.location="Brand.php";
                        </script>
                        <?php
                    }
            }
    else
     {
                  
                echo $upQry="update tbl_brand set  brand_name='".$name."'  where brand_id='".$brandid."'";
        if($Con->query($upQry))
                {
                    ?>
                    <script>
                    alert("updated")
                    window.location="Brand.php";
                    </script>
                    <?php
                    
              
          }
            }
            
}
        if(isset($_GET["Did"]))
            {
                $delQry = "delete from tbl_brand where brand_id = ".$_GET["Did"];
    
                if($Con->query($delQry))
                {
                ?>
                <script>
                alert("Deleted")
                window.location="Brand.php";
                </script>
                <?php
                }
            }
     if (isset($_GET["ed"])) {
        $selQry = "SELECT * FROM tbl_brand WHERE brand_id = '" . $_GET["ed"] . "'";
        $row = $Con->query($selQry);
        $data = $row->fetch_assoc();
        $brandid = $data['brand_id'];
        $brandname = $data['brand_name'];
    }
    ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>BRAND</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td>Brand Name</td>
      <td><label for="txt_name"></label>
      <input name="txt_id" type="hidden" value="<?php echo $brandid?>" />
      <input type="text" name="txt_name" id="txt_name"  value="<?php echo $brandname?>"/></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
  
  <p>$nbsp</p>
  <table width="332" border="1">
    <tr>
      <td>SI NO</td>
      <td>Brand name</td>
      <td>Action</td>
    </tr>
    <?php
	$n=0;
	$selQry="select * from tbl_brand";
	$row=$Con->query($selQry);
	while($data=$row->fetch_assoc())
	{
		$n++;
	?>
    <tr>
      <td><?php echo $n ?></td>
      <td><?php echo $data['brand_name'] ?></td>
      <td><a href="Brand.php?Did=<?php echo $data['brand_id']?> ">delete</a>
          <a href="Brand.php?ed=<?php echo $data['brand_id']?>">edit</a></td>
    </tr>
    <?php
	}
	?>
  </table>
  <p>&nbsp;</p>
</form>
</body>
</html>