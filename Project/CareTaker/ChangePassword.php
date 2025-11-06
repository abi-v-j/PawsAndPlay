<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

// ---------- caretaker ----------
$selqry = "select * from tbl_caretaker where caretaker_id='" . $_SESSION["cid"] . "'";
$row = $conn->query($selqry);
$data = $row->fetch_assoc();
$dbpassword = $data["caretaker_password"];

if (isset($_POST["btn_submit"])) {
  $old = $_POST["txt_oldpassword"];
  $new = $_POST["txt_newpassword"];
  $confirm = $_POST["txt_confirmpassword"];

  if ($dbpassword == $old) {
    if ($new == $confirm) {
      $upqry = "update tbl_caretaker set caretaker_password='" . $confirm . "' where caretaker_id='" . $_SESSION["cid"] . "'";
      if ($conn->query($upqry)) {
        echo "<script>alert('Password updated'); window.location='MyProfile.php';</script>";
      }
    } else {
      echo "<script>alert('Password mismatch');</script>";
    }
  } else {
    echo "<script>alert('Old password incorrect');</script>";
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Change Password</title>

  <!-- ===== Custom Stylish CSS ===== -->
  <style>
    /* unique namespace */
    .ctkpass-wrapper {
      --primary: #007bff;
      --primary-h: #0069d9;
      --muted: #6c757d;
      --radius: 16px;
      --shadow: 0 12px 36px rgba(0, 0, 0, .08);
      --font: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
    }

    .ctkpass-wrapper * {
      box-sizing: border-box;
      font-family: var(--font);
    }

    .ctkpass-wrapper {
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 100vh;
      background: #f0f4f8;
      padding: 30px;
    }

    .ctkpass-card {
      width: 100%;
      max-width: 420px;
      background: #fff;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      padding: 40px 35px;
    }

    .ctkpass-title {
      text-align: center;
      font-size: 22px;
      font-weight: 600;
      color: #111;
      margin-bottom: 25px;
    }

    .ctkpass-form table {
      width: 100%;
      border-collapse: collapse;
    }

    .ctkpass-form td {
      padding: 10px 0;
      font-size: 15px;
      color: #333;
    }

    .ctkpass-form input[type="password"] {
      width: 100%;
      padding: 10px 12px;
      font-size: 14px;
      border: 1px solid #ced4da;
      border-radius: 8px;
      outline: none;
      transition: 0.2s ease;
    }

    .ctkpass-form input[type="password"]:focus {
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
    }

    .ctkpass-btns {
      text-align: center;
      margin-top: 25px;
      display: flex;
      justify-content: center;
      gap: 10px;
    }

    .ctkpass-btns input[type="submit"],
    .ctkpass-btns input[type="button"] {
      padding: 10px 20px;
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: 0.25s;
    }

    .ctkpass-btns input[type="submit"] {
      background: var(--primary);
      color: #fff;
    }

    .ctkpass-btns input[type="submit"]:hover {
      background: var(--primary-h);
    }

    .ctkpass-btns input[type="button"] {
      background: #e9ecef;
      color: #212529;
    }

    .ctkpass-btns input[type="button"]:hover {
      background: #dee2e6;
    }

    .ctkpass-note {
      margin-top: 15px;
      font-size: 13px;
      color: var(--muted);
      text-align: center;
      line-height: 1.4;
    }
  </style>
</head>

<body>
  <div class="ctkpass-wrapper">
    <div class="ctkpass-card">
      <div class="ctkpass-title">Change Password</div>

      <form method="post" class="ctkpass-form">
        <table>
          <tr>
            <td>Old Password</td>
            <td><input required type="password" name="txt_oldpassword" /></td>
          </tr>
          <tr>
            <td>New Password</td>
            <td><input required type="password" name="txt_newpassword"
                pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                title="At least 8 characters, one number, one uppercase and one lowercase letter." /></td>
          </tr>
          <tr>
            <td>Confirm Password</td>
            <td><input required type="password" name="txt_confirmpassword" /></td>
          </tr>
        </table>

        <div class="ctkpass-btns">
          <input type="submit" name="btn_submit" value="Submit" />
          <input type="button" value="Cancel" onclick="window.location='MyProfile.php';" />
        </div>
      </form>

      <div class="ctkpass-note">
        Password must be at least 8 characters long, contain one uppercase letter, one lowercase letter, and one number.
      </div>
    </div>
  </div>
</body>

</html>

<?php include("Foot.php"); ?>
