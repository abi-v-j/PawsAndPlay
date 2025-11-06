<?php
/*-------------------------------------------
  Vendor Change Password
  uid  → vid
  tbl_user → tbl_vendor
-------------------------------------------*/
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

if (!isset($_SESSION['vid'])) {          // 1. guard-clause
    header('Location: ../Login.php');
    exit();
}
$vid = $_SESSION['vid'];

// 2. current password from DB
$row = $conn->query("SELECT vendor_password FROM tbl_vendor WHERE vendor_id='$vid'")->fetch_assoc();
$dbPass = $row['vendor_password'];

// 3. update logic
if (isset($_POST['btn_submit'])) {
    $old = $_POST['txt_oldpassword'];
    $new = $_POST['txt_newpassword'];
    $confirm = $_POST['txt_confirmpassword'];

    if ($dbPass === $old) {
        if ($new === $confirm) {
            $conn->query("UPDATE tbl_vendor SET vendor_password='$confirm' WHERE vendor_id='$vid'");
            echo "<script>alert('Password updated'); window.location='VendorProfile.php';</script>";
            exit();
        } else {
            echo "<script>alert('New & confirm do not match')</script>";
        }
    } else {
        echo "<script>alert('Old password incorrect')</script>";
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Change Vendor Password</title>

<!-- ==========  PREMIUM STYLES  ========== -->
<style>
/* ----------  UNIQUE NAMESPACE  ---------- */
.vcp-reset{
    --primary     : #2563eb;
    --primary-h   : #1d4ed8;
    --danger      : #ef4444;
    --muted       : #6b7280;
    --radius      : 14px;
    --shadow      : 0 12px 32px rgba(0,0,0,.08);
    --font        : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.vcp-reset *,.vcp-reset *::before,.vcp-reset *::after{box-sizing:border-box;font-family:var(--font);}
.vcp-reset{margin:0;padding:0;}

/* ----------  LAYOUT  ---------- */
.vcp-wrapper{
    display:flex;align-items:center;justify-content:center;
    min-height:100vh;background:#f8fafc;padding:30px;
}
.vcp-card{
    width:100%;max-width:440px;
    background:#fff;border-radius:var(--radius);
    box-shadow:var(--shadow);padding:48px 40px;
}

/* ----------  TYPOGRAPHY  ---------- */
.vcp-title{
    font-size:26px;font-weight:700;margin:0 0 10px;color:#111;
    letter-spacing:-.4px;
}
.vcp-sub{
    font-size:14px;color:var(--muted);margin:0 0 36px;
}

/* ----------  FORM  ---------- */
.vcp-group{position:relative;margin-bottom:24px;}
.vcp-label{
    display:block;font-size:13px;font-weight:500;
    margin-bottom:8px;color:#374151;
}
.vcp-input{
    width:100%;height:52px;padding:0 16px;
    border:1px solid #d1d5db;border-radius:8px;
    font-size:15px;transition:.25s;background:#fff;
}
.vcp-input:focus{
    border-color:var(--primary);outline:none;
    box-shadow:0 0 0 3px rgba(37,99,235,.15);
}

/* ----------  ACTIONS  ---------- */
.vcp-actions{
    display:flex;gap:12px;margin-top:36px;
}
.vcp-btn{
    flex:1;height:52px;border:none;border-radius:8px;
    font-size:15px;font-weight:600;cursor:pointer;
    transition:.25s;
}
.vcp-primary{
    background:var(--primary);color:#fff;
}
.vcp-primary:hover{background:var(--primary-h);}
.vcp-secondary{
    background:#e5e7eb;color:#111;
}
.vcp-secondary:hover{background:#d1d5db;}
</style>
</head>

<body class="vcp-reset">
<div class="vcp-wrapper">
  <form method="post" class="vcp-card" autocomplete="off">
      <h2 class="vcp-title">Change Password</h2>
      <p class="vcp-sub">Update your vendor account password</p>

      <div class="vcp-group">
          <label class="vcp-label">Current Password</label>
          <input class="vcp-input" required type="password" name="txt_oldpassword" placeholder="Enter current password">
      </div>

      <div class="vcp-group">
          <label class="vcp-label">New Password</label>
          <input class="vcp-input" required type="password" name="txt_newpassword"
                 pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                 title="Minimum 8 characters, 1 uppercase, 1 lowercase, 1 number"
                 placeholder="Create new password">
      </div>

      <div class="vcp-group">
          <label class="vcp-label">Confirm Password</label>
          <input class="vcp-input" required type="password" name="txt_confirmpassword" placeholder="Repeat new password">
      </div>

      <div class="vcp-actions">
          <button type="submit" name="btn_submit" class="vcp-btn vcp-primary">Update Password</button>
          <button type="button" class="vcp-btn vcp-secondary" onclick="location.href='VendorProfile.php'">Cancel</button>
      </div>
  </form>
</div>
</body>
</html>
<?php include("Foot.php"); ?>