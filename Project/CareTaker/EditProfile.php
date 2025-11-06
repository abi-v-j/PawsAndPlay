<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

// 1️⃣ Guard clause — only caretakers allowed
if (!isset($_SESSION['cid'])) {
    header('Location: ../Login.php');
    exit();
}
$cid = $_SESSION['cid'];

// 2️⃣ Fetch caretaker data
$selQry = "
    SELECT c.*, p.place_name, d.district_name
    FROM tbl_caretaker c
    INNER JOIN tbl_place p ON c.place_id = p.place_id
    INNER JOIN tbl_district d ON p.district_id = d.district_id
    WHERE c.caretaker_id = $cid
";
$res  = $conn->query($selQry);
$data = $res->fetch_assoc();

// 3️⃣ Handle profile update
if (isset($_POST['btn_update'])) {
    $name    = $conn->real_escape_string($_POST['txt_name']);
    $email   = $conn->real_escape_string($_POST['txt_email']);
    $address = $conn->real_escape_string($_POST['txt_address']);

    $upQry = "
        UPDATE tbl_caretaker SET
            caretaker_name    = '$name',
            caretaker_email   = '$email',
            caretaker_address = '$address'
        WHERE caretaker_id = $cid
    ";

    if ($conn->query($upQry)) {
        echo "<script>alert('Profile updated successfully!'); window.location='MyProfile.php';</script>";
    } else {
        echo "<script>alert('Update failed. Please try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Caretaker Profile</title>

<!-- ========== MODERN STYLING ========== -->
<style>
.ctp-wrapper{
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --radius    : 14px;
    --shadow    : 0 8px 30px rgba(0,0,0,.1);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.ctp-wrapper *{box-sizing:border-box;font-family:var(--font);}
.ctp-wrapper{
    display:flex;align-items:center;justify-content:center;
    min-height:100vh;background:#f5f7fb;padding:30px;
}
.ctp-card{
    width:100%;max-width:480px;background:#fff;border-radius:var(--radius);
    box-shadow:var(--shadow);padding:40px 35px;
}
.ctp-title{
    font-size:26px;font-weight:600;margin:0 0 30px;text-align:center;color:#111;
}
.ctp-group{margin-bottom:22px;}
.ctp-group label{
    display:block;font-size:14px;font-weight:500;margin-bottom:8px;color:#333;
}
.ctp-group input,
.ctp-group textarea{
    width:100%;padding:12px 14px;border:1px solid #d0d5dd;border-radius:8px;
    font-size:15px;transition:.25s;resize:vertical;
}
.ctp-group input:focus,
.ctp-group textarea:focus{
    border-color:var(--primary);outline:none;box-shadow:0 0 0 3px rgba(13,110,253,.15);
}
.ctp-actions{margin-top:32px;text-align:center;}
.ctp-btn{
    min-width:140px;height:46px;border:none;border-radius:8px;
    font-size:15px;font-weight:500;cursor:pointer;transition:.25s;
}
.ctp-btn-primary{background:var(--primary);color:#fff;}
.ctp-btn-primary:hover{background:var(--primary-h);}
</style>

</head>
<body>

<!-- ========= MARKUP ========= -->
<div class="ctp-wrapper">
  <form method="post" class="ctp-card" autocomplete="off">
      <h2 class="ctp-title">Edit Profile</h2>

      <div class="ctp-group">
          <label>Name</label>
          <input required type="text" name="txt_name"
                 pattern="^[A-Z][a-zA-Z ]*$"
                 title="Only letters, space and first letter capital"
                 value="<?php echo htmlspecialchars($data['caretaker_name']); ?>">
      </div>

      <div class="ctp-group">
          <label>Email</label>
          <input required type="email" name="txt_email"
                 value="<?php echo htmlspecialchars($data['caretaker_email']); ?>">
      </div>

      

      <div class="ctp-group">
          <label>Address</label>
          <textarea required name="txt_address" rows="3"><?php
              echo htmlspecialchars($data['caretaker_address']);
          ?></textarea>
      </div>

      <div class="ctp-actions">
          <button type="submit" name="btn_update" class="ctp-btn ctp-btn-primary">Save Changes</button>
      </div>
  </form>
</div>

</body>
</html>

<?php include("Foot.php"); ?>
