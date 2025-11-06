<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

// —— 1.  Guard-clause: only vendors allowed ——
if (!isset($_SESSION['vid'])) {
    header('Location: ../Login.php');
    exit();
}
$vid = $_SESSION['vid'];

// —— 2.  Pull current vendor data ——
$selQry = "
    SELECT v.*, p.place_name, d.district_name
    FROM tbl_vendor v
    INNER JOIN tbl_place p ON v.place_id = p.place_id
    INNER JOIN tbl_district d ON p.district_id = d.district_id
    WHERE v.vendor_id = $vid
";
$res  = $conn->query($selQry);
$data = $res->fetch_assoc();

// —— 3.  Update logic ——
if (isset($_POST['btn_update'])) {
    $name    = $conn->real_escape_string($_POST['txt_name']);
    $email   = $conn->real_escape_string($_POST['txt_email']);
    $address = $conn->real_escape_string($_POST['txt_address']);

    $upQry = "UPDATE tbl_vendor SET
                vendor_name    = '$name',
                vendor_email   = '$email',
                vendor_address = '$address'
              WHERE vendor_id  = $vid";
    if ($conn->query($upQry)) {
        echo "<script>alert('Profile updated!'); window.location='MyProfile.php'</script>";
    } else {
        echo "<script>alert('Update failed.');</script>";
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Vendor Profile</title>

<!-- =========  PREMIUM STYLES  ========= -->
<style>
/* unique namespace */
.vep-wrapper{
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --muted     : #6c757d;
    --radius    : 14px;
    --shadow    : 0 10px 30px rgba(0,0,0,.08);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.vep-wrapper *{box-sizing:border-box;font-family:var(--font);}
.vep-wrapper{
    display:flex;align-items:center;justify-content:center;min-height:100vh;
    background:#f5f7fb;padding:30px;
}
.vep-card{
    width:100%;max-width:480px;
    background:#fff;border-radius:var(--radius);
    box-shadow:var(--shadow);padding:40px 35px;
}
.vep-title{
    font-size:26px;font-weight:600;margin:0 0 30px;text-align:center;color:#111;
}
.vep-group{margin-bottom:22px;}
.vep-group label{
    display:block;font-size:14px;font-weight:500;margin-bottom:8px;color:#333;
}
.vep-group input,
.vep-group textarea{
    width:100%;padding:12px 14px;border:1px solid #d0d5dd;border-radius:8px;
    font-size:15px;transition:.25s;resize:vertical;
}
.vep-group input:focus,
.vep-group textarea:focus{
    border-color:var(--primary);outline:none;box-shadow:0 0 0 3px rgba(13,110,253,.15);
}
.vep-actions{margin-top:32px;text-align:center;}
.vep-btn{
    min-width:140px;height:46px;border:none;border-radius:8px;
    font-size:15px;font-weight:500;cursor:pointer;transition:.25s;
}
.vep-btn-primary{background:var(--primary);color:#fff;}
.vep-btn-primary:hover{background:var(--primary-h);}
</style>

</head>
<body>

<!-- =========  MARKUP  ========= -->
<div class="vep-wrapper">
  <form method="post" class="vep-card" autocomplete="off">
      <h2 class="vep-title">Edit Profile</h2>

      <div class="vep-group">
          <label>Name</label>
          <input required type="text" name="txt_name"
                 pattern="^[A-Z]+[a-zA-Z ]*$"
                 title="Only alphabets & spaces, first letter capital"
                 value="<?php echo htmlspecialchars($data['vendor_name']); ?>">
      </div>

      <div class="vep-group">
          <label>Email</label>
          <input required type="email" name="txt_email"
                 value="<?php echo htmlspecialchars($data['vendor_email']); ?>">
      </div>

   
      <div class="vep-group">
          <label>Address</label>
          <textarea required name="txt_address" rows="3"><?php
              echo htmlspecialchars($data['vendor_address']);
          ?></textarea>
      </div>

      <div class="vep-actions">
          <button type="submit" name="btn_update" class="vep-btn vep-btn-primary">Save Changes</button>
      </div>
  </form>
</div>

</body>
</html>
<?php include("Foot.php"); ?>