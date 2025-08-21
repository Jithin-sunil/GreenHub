<?php
include("../Assets/Connection/Connection.php");
session_start();
 $select="select * from tbl_admin where admin_id='".$_SESSION['aid']."'";
 $row=$Con->query($select);
 $data=$row->fetch_assoc();
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Admin-profile</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
 <!-- Bootstrap & Font Awesome CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
  body {
    margin: 0;
    padding: 0;
    min-height: 100vh;
    background: linear-gradient(to right, #004e92, #000428);
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .admin-profile-card {
    background-color: #ffffff;
    border-radius: 16px;
    padding: 35px;
    max-width: 480px;
    width: 100%;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    color: #333;
    animation: fadeIn 0.6s ease-in-out;
  }

  .admin-profile-card h2 {
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 5px;
    color: #004e92;
  }

  .admin-profile-card p.subtitle {
    font-size: 0.95rem;
    color: #6c757d;
    margin-bottom: 25px;
  }

  .info-row {
    display: flex;
    align-items: flex-start;
    margin-bottom: 20px;
  }

  .info-icon {
    font-size: 1.2rem;
    color: #0d6efd;
    width: 30px;
  }

  .info-content {
    flex: 1;
  }

  .info-label {
    font-size: 0.85rem;
    font-weight: 600;
    color: #555;
    margin-bottom: 4px;
  }

  .info-value {
    font-size: 1rem;
    font-weight: 500;
    color: #212529;
  }

  .footer-note {
    text-align: center;
    font-size: 0.85rem;
    color: #888;
    margin-top: 25px;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>

<div class="admin-profile-card">
  <h2><?php echo $data['admin_name']; ?></h2>
  <p class="subtitle">Administrator Profile</p>

  <div class="info-row">
    <div class="info-icon"><i class="fas fa-user"></i></div>
    <div class="info-content">
      <div class="info-label">Name</div>
      <div class="info-value"><?php echo $data['admin_name']; ?></div>
    </div>
  </div>

  <div class="info-row">
    <div class="info-icon"><i class="fas fa-envelope"></i></div>
    <div class="info-content">
      <div class="info-label">Email</div>
      <div class="info-value"><?php echo $data['admin_email']; ?></div>
    </div>
  </div>

  <div class="info-row">
    <div class="info-icon"><i class="fas fa-calendar-alt"></i></div>
    <div class="info-content">
      <div class="info-label">Joined Date</div>
      <div class="info-value"><?php echo date("F j, Y", strtotime($data['created_at'] ?? '2022-01-01')); ?></div>
    </div>
  </div>

  <div class="footer-note">&copy; <?php echo date("Y"); ?> Admin Panel</div>
</div>

</form>
</body>
</html>