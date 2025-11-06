<?php
/* -------------------------------------------
   Vendor Profile Page
   Replaces every user-centric column with
   the corresponding vendor column.
-------------------------------------------*/
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

// 1. Make sure a vendor is logged-in
if (!isset($_SESSION['vid'])) {
    header('Location: ../Login.php');   // or your vendor-login page
    exit();
}

$vid = $_SESSION['vid'];

// 2. Pull vendor data together with place & district
$selQry = "
    SELECT v.*, 
           p.place_name, 
           d.district_name
    FROM tbl_vendor v
    INNER JOIN tbl_place p ON v.place_id = p.place_id
    INNER JOIN tbl_district d ON p.district_id = d.district_id
    WHERE v.vendor_id = $vid
";

$res = $conn->query($selQry);
if (!$res || $res->num_rows === 0) {
    die('Vendor record not found.');
}
$row = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Vendor Profile</title>

    <!-- ==========  PREMIUM STYLES  ========== -->
    <style>
    /* unique namespace */
    .vp-wrapper{
        --primary   : #0d6efd;
        --primary-h : #0b5ed7;
        --muted     : #6c757d;
        --radius    : 16px;
        --shadow    : 0 12px 36px rgba(0,0,0,.08);
        --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
    }
    .vp-wrapper *{box-sizing:border-box;font-family:var(--font);}
    .vp-wrapper{
        display:flex;align-items:center;justify-content:center;min-height:100vh;
        background:#f5f7fb;padding:30px;
    }
    .vp-card{
        width:100%;max-width:460px;
        background:#fff;border-radius:var(--radius);
        box-shadow:var(--shadow);padding:40px 35px;text-align:center;
    }
    .vp-avatar{
        width:140px;height:140px;border-radius:50%;object-fit:cover;
        border:4px solid #fff;box-shadow:0 4px 12px rgba(0,0,0,.12);
        margin-bottom:20px;
    }
    .vp-name{
        font-size:24px;font-weight:600;margin:0 0 6px;color:#111;
    }
    .vp-email{
        font-size:15px;color:var(--muted);margin-bottom:25px;
    }
    .vp-row{
        display:flex;justify-content:space-between;padding:10px 0;
        font-size:15px;border-bottom:1px solid #f1f3f5;
    }
    .vp-row:last-of-type{border:none;}
    .vp-label{font-weight:500;color:#444;}
    .vp-value{color:#222;}
    .vp-actions{margin-top:30px;display:flex;gap:12px;justify-content:center;}
    .vp-btn{
        padding:10px 22px;border-radius:8px;font-size:14px;font-weight:500;
        text-decoration:none;transition:.25s;
    }
    .vp-btn-primary{background:var(--primary);color:#fff;}
    .vp-btn-primary:hover{background:var(--primary-h);}
    .vp-btn-secondary{background:#e9ecef;color:#212529;}
    .vp-btn-secondary:hover{background:#dee2e6;}
    </style>
</head>
<body>

<!-- ==========  MARKUP  ========== -->
<div class="vp-wrapper">
  <div class="vp-card">
      <img class="vp-avatar" src="../Assets/Files/Vendor/Photo/<?php echo $row['vendor_photo']; ?>" alt="Vendor Photo">

      <div class="vp-name"><?php echo htmlspecialchars($row['vendor_name']); ?></div>
      <div class="vp-email"><?php echo htmlspecialchars($row['vendor_email']); ?></div>

     
      <div class="vp-row">
          <span class="vp-label">Address</span>
          <span class="vp-value"><?php echo htmlspecialchars($row['vendor_address']); ?></span>
      </div>
      <div class="vp-row">
          <span class="vp-label">Place</span>
          <span class="vp-value"><?php echo htmlspecialchars($row['place_name']); ?></span>
      </div>
      <div class="vp-row">
          <span class="vp-label">District</span>
          <span class="vp-value"><?php echo htmlspecialchars($row['district_name']); ?></span>
      </div>

      <div class="vp-actions">
          <a class="vp-btn vp-btn-primary" href="EditProfile.php">Edit Profile</a>
          <a class="vp-btn vp-btn-secondary" href="ChangePassword.php">Change Password</a>
      </div>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>