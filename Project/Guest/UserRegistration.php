<?php
$disid="";
$plcid="";
include("../Assets/Connection/Connection.php");
if (isset($_POST['btn_submit']))
{ 
  $place= $_POST["sel_place"];
  $photo=$_FILES['file_photo']['name'];
  $path=$_FILES['file_photo']['tmp_name'];
  move_uploaded_file($path,'../Assets/Files/User/photo/'.$photo);
  $username = $_POST['txt_name'];
  $useremail = $_POST['txt_email'];
  $usercontact = $_POST['txt_contact'];
  $useraddres = $_POST['txt_address'];
  $userpassword = $_POST['txt_password'];
  $insQry = "insert into tbl_user(user_name,user_email,user_contact,user_address,user_photo,user_password,place_id)
  values('".$username."','".$useremail."','".$usercontact."','".$useraddres."','".$photo."','".$userpassword."','".$place."')";
if($Con->query($insQry))
    {
      ?>
       <script>
       alert("Registration Successfull");
        window.location="Login.php";
      </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <link rel="icon" href="../Assets/Template/Main/images/bf.jpg" type="image/gif " />
  <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
  <style>
  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background-color: #f5f7fa;
    height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .container {
    display: flex;
    background-color: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    max-width: 850px;
    width: 95%;
    height: 500px;
  }

  .lottie-container {
    flex: 1;
    background-color: #eafaf1;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .form-container {
    flex: 1;
    padding: 25px 20px;
    overflow-y: auto;
  }

  h2 {
    text-align: center;
    color: #0c9947;
    margin-bottom: 15px;
    font-size: 22px;
  }

  form label {
    display: block;
    margin-bottom: 4px;
    font-weight: 500;
    color: #333;
    font-size: 14px;
  }

  form input,
  form select,
  form textarea {
    width: 100%;
    padding: 8px;
    margin-bottom: 12px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
  }

  textarea {
    resize: vertical;
  }

  input[type="submit"] {
    background-color: #0c9947;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 6px;
    font-size: 15px;
    cursor: pointer;
    transition: background 0.3s ease;
  }

  input[type="submit"]:hover {
    background-color: #0a7e3c;
  }

  @media screen and (max-width: 768px) {
    .container {
      flex-direction: column;
      height: auto;
    }

    .lottie-container {
      display: none;
    }
  }
</style>

</head>
<body>
  <div class="container">
    <div class="lottie-container">
      <lottie-player src="../Assets/Template/EV.json" background="transparent" speed="1" style="width: 100%; height: 400px;" loop autoplay></lottie-player>
    </div>

    <div class="form-container">
      <h2>User Registration</h2>
      <form enctype="multipart/form-data" method="post">
        <label for="txt_name">Full Name</label>
        <input type="text" name="txt_name" id="txt_name" placeholder="John Doe" required pattern="^[A-Z]+[a-zA-Z ]*$" title="Name must start with a capital letter and contain only letters/spaces" />

        <label for="txt_email">Email</label>
        <input type="email" name="txt_email" id="txt_email" required />

        <label for="txt_contact">Contact</label>
        <input type="text" name="txt_contact" id="txt_contact" maxlength="10" required pattern="[6-9]{1}[0-9]{9}" title="Valid Indian number starting with 6-9" />

        <label for="txt_address">Address</label>
        <textarea name="txt_address" id="txt_address" rows="3" required></textarea>

        <label for="file_photo">Upload Photo</label>
        <input type="file" name="file_photo" id="file_photo" required accept="image/*" />

        <label for="sel_district">District</label>
        <select name="sel_district" id="sel_district" onchange="getPlace(this.value)" required>
          <option value="">--Select District--</option>
          <?php
            $selQry = "SELECT * FROM tbl_district";
            $row = $Con->query($selQry);
            while ($data = $row->fetch_assoc()) {
              echo "<option value='{$data['district_id']}'>{$data['district_name']}</option>";
            }
          ?>
        </select>

        <label for="sel_place">Place</label>
        <select name="sel_place" id="sel_place" required>
          <option value="">--Select Place--</option>
        </select>

        <label for="txt_password">Password</label>
        <input type="password" name="txt_password" id="txt_password" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must include uppercase, lowercase, number, and at least 8 characters" />

        <input type="submit" name="btn_submit" value="Register Now" />
      </form>
    </div>
  </div>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.7.4/lottie.min.js"></script>
  <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getPlace(did) {
      $.ajax({
        url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
        success: function(result) {
          $("#sel_place").html(result);
        }
      });
    }
  </script>
</body>
</html>
