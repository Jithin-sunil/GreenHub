<?php
$disid="";
$plcid="";
include("Header.php");
include("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
{ 

}
?>
<!DOCTYPE html
  PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>

  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>user view station</title>
  <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
  <style>
    table,
    td,
    th {
      border: 1px solid black;
      color: black;
    }

    footer {
      padding-top: 40px;
    }
  </style>
</head>

<body>
  <h3>Ev-stations </h3>
  <form id="form1" name="form1" method="post" action="">
    <table width="200" border="1" align="center">
      <tr>
        <td>District</td>
        <td> <select name="sel_district" id="sel_district" onChange="getPlace(this.value)" required="required">
            <option>--Select--</option>
            <?php
      $selQry="select * from tbl_district";
      $row=$Con->query($selQry);
      while($data=$row->fetch_assoc())
      {
      ?>
            <option value="<?php echo $data['district_id']?>">
              <?php echo $data['district_name']?>
            </option>
            <?php
      }
      ?>
          </select>
        </td>
        <td>place</td>
        <td><label for="sel_place"></label>
          <select name="sel_place" id="sel_place" onChange="getevstation(this.value)" required="required">
            <option value="">--select--</option>
          </select>
        </td>
      </tr>
    </table>

    <table border="1" id="result" align="center">
      <tr>
        <td>SI no</td>
        <td>Name</td>
        <td>Email</td>
        <td>Contact</td>
        <td>Description</td>
        <td>Photo</td>
        <td> District </td>
        <td> Place </td>
        <td>action</td>
        <td>ratings</td>

        <?php
      $p=0;
      $selQry = " SELECT evstation_id, evstation_name, evstation_email, evstation_contact,evstation_description, evstation_photo, place_name, district_name FROM tbl_evstation ev  inner JOIN tbl_place p ON ev.place_id = p.place_id inner JOIN tbl_district d ON p.district_id = d.district_id where evstation_status ='1' ";
    
      $rowS=$Con->query($selQry);
      while($data=$rowS->fetch_assoc())
      {
        $p++;  
        ?>

      <tr>
        <td>
          <?php echo $p ?>
        </td>
        <td>
          <?php echo $data['evstation_name']?>
        </td>
        <td>
          <?php echo $data['evstation_email']?>
        </td>
        <td>
          <?php echo $data['evstation_contact']?>
        </td>
        <td>
          <?php echo $data['evstation_description']?>
        </td>
        <td>
          <img src="../Assets/Files/evstation/photo/<?php echo $data['evstation_photo']; ?>" width="100" height="100" />
        </td>

        <td>
          <?php echo $data['district_name']?>
        </td>
        <td>
          <?php echo $data['place_name']?>
        </td>
        <td><a href="booking.php?ei=<?php echo $data['evstation_id']?>">booking</a></td>
         <td>
              <?php
              $average_rating = 0;
              $total_review = 0;
              $five_star_review = 0;
              $four_star_review = 0;
              $three_star_review = 0;
              $two_star_review = 0;
              $one_star_review = 0;
              $total_user_rating = 0;
               $query = "SELECT * FROM tbl_rating where evstation_id = '".$data["evstation_id"]."' ORDER BY rating_id DESC";
              $result = $Con->query($query);
              while($row = $result->fetch_assoc()) {
                if($row["rating_data"] == '5') { $five_star_review++; }
                if($row["rating_data"] == '4') { $four_star_review++; }
                if($row["rating_data"] == '3') { $three_star_review++; }
                if($row["rating_data"] == '2') { $two_star_review++; }
                if($row["rating_data"] == '1') { $one_star_review++; }
                $total_review++;
                $total_user_rating = $total_user_rating + $row["rating_data"];
              }
              if($total_review == 0 || $total_user_rating == 0) {
                $average_rating = 0;
              } else {
                $average_rating = $total_user_rating / $total_review;
              }
              ?>
              <p align="center" style="color:#F96;font-size:20px">
                <?php
                if($average_rating == 5 || $average_rating == 4.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                <?php
                } elseif($average_rating == 4 || $average_rating == 3.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 3 || $average_rating == 2.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 2 || $average_rating == 1.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 1) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } else {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                }
                ?>
              </p>
            </td>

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
<script src="../Assets/JQ/jQuery.js"></script>
<script>
  function getPlace(did) {
    $.ajax({
      url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
      success: function (result) {
        $("#sel_place").html(result);
      }
    });
  }
</script>
<script>
  function getevstation(did) {
    $.ajax({
      url: "../Assets/AjaxPages/Ajaxevstation.php?did=" + did,
      success: function (result) {
        $("#result").html(result);
      }
    });
  }
</script>