<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

$selqry = "
    SELECT * 
    FROM tbl_caretaker c
    INNER JOIN tbl_place p ON c.place_id = p.place_id
    INNER JOIN tbl_district d ON p.district_id = d.district_id
    WHERE c.caretaker_id = '" . $_SESSION['cid'] . "'";
$result = $conn->query($selqry);
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Caretaker Profile</title>

  <!-- ======= Custom Modern CSS ======= -->
  <style>
    /* unique namespace */
    .ctkp-wrapper {
      --primary: #007bff;
      --primary-h: #0069d9;
      --muted: #6c757d;
      --radius: 16px;
      --shadow: 0 12px 36px rgba(0, 0, 0, .08);
      --font: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .ctkp-wrapper * {
      box-sizing: border-box;
      font-family: var(--font);
    }

    .ctkp-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: #f0f4f8;
      padding: 30px;
    }

    .ctkp-card {
      width: 100%;
      max-width: 460px;
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 40px 35px;
      text-align: center;
    }

    .ctkp-avatar {
      width: 140px;
      height: 140px;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
      margin-bottom: 20px;
      background: #e9ecef;
      display: inline-block;
    }

    .ctkp-name {
      font-size: 24px;
      font-weight: 600;
      margin: 0 0 6px;
      color: #111;
    }

    .ctkp-email {
      font-size: 15px;
      color: var(--muted);
      margin-bottom: 25px;
    }

    .ctkp-row {
      display: flex;
      justify-content: space-between;
      padding: 10px 0;
      font-size: 15px;
      border-bottom: 1px solid #f1f3f5;
    }

    .ctkp-row:last-of-type {
      border: none;
    }

    .ctkp-label {
      font-weight: 500;
      color: #444;
      text-align: left;
    }

    .ctkp-value {
      color: #222;
      text-align: right;
    }

    .ctkp-actions {
      margin-top: 30px;
      display: flex;
      gap: 12px;
      justify-content: center;
    }

    .ctkp-btn {
      padding: 10px 22px;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      text-decoration: none;
      transition: .25s;
    }

    .ctkp-btn-primary {
      background: var(--primary);
      color: #fff;
    }

    .ctkp-btn-primary:hover {
      background: var(--primary-h);
    }

    .ctkp-btn-secondary {
      background: #e9ecef;
      color: #212529;
    }

    .ctkp-btn-secondary:hover {
      background: #dee2e6;
    }
  </style>
</head>

<body>
  <div class="ctkp-wrapper">
    <div class="ctkp-card">

      <!-- profile image placeholder (if you have caretaker photo, show it here) -->

      <div class="ctkp-name"><?php echo htmlspecialchars($data['caretaker_name']); ?></div>
      <div class="ctkp-email"><?php echo htmlspecialchars($data['caretaker_email']); ?></div>

      <div class="ctkp-row">
        <span class="ctkp-label">Experience</span>
        <span class="ctkp-value"><?php echo htmlspecialchars($data['caretaker_experience']); ?> years</span>
      </div>

      <div class="ctkp-row">
        <span class="ctkp-label">Address</span>
        <span class="ctkp-value"><?php echo htmlspecialchars($data['caretaker_address']); ?></span>
      </div>

      <div class="ctkp-row">
        <span class="ctkp-label">Place</span>
        <span class="ctkp-value"><?php echo htmlspecialchars($data['place_name']); ?></span>
      </div>

      <div class="ctkp-row">
        <span class="ctkp-label">District</span>
        <span class="ctkp-value"><?php echo htmlspecialchars($data['district_name']); ?></span>
      </div>

      <div class="ctkp-actions">
        <a class="ctkp-btn ctkp-btn-primary" href="EditProfile.php">Edit Profile</a>
        <a class="ctkp-btn ctkp-btn-secondary" href="ChangePassword.php">Change Password</a>
      </div>

    </div>
  </div>
</body>

</html>

<?php include("Foot.php"); ?>
