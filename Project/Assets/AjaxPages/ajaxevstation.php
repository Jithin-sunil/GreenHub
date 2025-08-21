<?php
      include("../Connection/Connection.php");
      ?>
<table width="200" border="1">
    <tr>
      <td>SI no</td>
      <td>Name</td>
      <td>Email</td>
      <td>Contact</td>
      <td>Description</td>
      <td>Photo</td>
      <td> District </td>
      <td> Place </td>
      <td>action<td>
    </tr>
      <?php
      $p=0;
      $selQry = " SELECT evstation_id, evstation_name, evstation_email, evstation_contact,evstation_description, evstation_photo, place_name, district_name FROM tbl_evstation ev  inner JOIN tbl_place p ON ev.place_id = p.place_id inner JOIN tbl_district d ON p.district_id = d.district_id where ev.place_id='".$_GET['did']."' and evstation_status ='1'";
    
      $rowS=$Con->query($selQry);
      while($data=$rowS->fetch_assoc())
      {
        $p++;  
        ?>
    
        <tr>
          <td><?php echo $p ?></td>
          <td><?php echo $data['evstation_name']?></td>
          <td><?php echo $data['evstation_email']?></td>
          <td><?php echo $data['evstation_contact']?></td>
          <td><?php echo $data['evstation_description']?></td>
         <td>
      <img src="../Assets/Files/evstation/photo/<?php echo $data['evstation_photo']; ?>" width="100" height="100"/>
    </td>
    
          <td><?php echo $data['district_name']?></td>
          <td><?php echo $data['place_name']?></td>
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