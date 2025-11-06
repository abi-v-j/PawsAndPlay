<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

/* ---------- assign caretaker ---------- */
if (isset($_POST['assign_btn'])) {
    $bookservicebody_id = $_POST['bookservicebody_id'];
    $caretaker_id = $_POST['caretaker_id'];
    $status = $_POST['current_status'];

    $up = "
        UPDATE tbl_bookservicebody 
        SET caretaker_id = '$caretaker_id', bookservicebody_status = '$status'
        WHERE bookservicebody_id = '$bookservicebody_id'
    ";
    $conn->query($up);
    ?>
    <script>alert('Caretaker assigned successfully!'); window.location='ViewServceBooking.php';</script>
    <?php
    exit();
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>View Service Bookings</title>

<!-- ✅ CUSTOM STYLING -->
<style>
.vbs-wrapper {
  --primary: #0d6efd;
  --primary-dark: #0b5ed7;
  --light-bg: #f8f9fa;
  --muted: #6c757d;
  --radius: 10px;
  --shadow: 0 4px 20px rgba(0,0,0,0.08);
  --font: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
.vbs-wrapper * {
  box-sizing: border-box;
  font-family: var(--font);
}

.vbs-wrapper {
  background: var(--light-bg);
  padding: 40px 20px;
  min-height: 100vh;
}

.vbs-wrapper h3 {
  text-align: center;
  font-size: 28px;
  font-weight: 600;
  margin-bottom: 30px;
  color: #212529;
}

.vbs-card {
  background: #fff;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  padding: 25px 30px;
  margin-bottom: 40px;
  overflow-x: auto;
}

.vbs-header h4 {
  margin: 0;
  color: var(--primary);
  font-size: 20px;
  font-weight: 600;
}

.vbs-header p {
  color: var(--muted);
  font-size: 14px;
  line-height: 1.6;
  margin-top: 8px;
}

.vbs-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 20px;
}
.vbs-table th, .vbs-table td {
  padding: 12px;
  text-align: center;
  border-bottom: 1px solid #e9ecef;
  font-size: 15px;
}
.vbs-table th {
  background: #f1f3f5;
  color: #333;
  font-weight: 600;
}
.vbs-table tr:hover td {
  background: #fafafa;
}

.vbs-photo img {
  width: 60px;
  height: 60px;
  object-fit: cover;
  border-radius: 8px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.08);
}

.vbs-status {
  font-weight: 600;
}
.vbs-status.pending { color: #ffc107; }
.vbs-status.accepted { color: #0d6efd; }
.vbs-status.started { color: #20c997; }
.vbs-status.completed { color: #198754; }

.vbs-action a {
  color: var(--primary);
  font-weight: 600;
  text-decoration: none;
  transition: 0.2s;
}
.vbs-action a:hover {
  color: var(--primary-dark);
  text-decoration: underline;
}
.vbs-action span {
  color: gray;
}

.vbs-total {
  text-align: right;
  padding-top: 12px;
  font-weight: 600;
  color: #000;
  border-top: 1px solid #dee2e6;
  font-size: 16px;
}

.assign-form {
  margin-top: 15px;
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 10px;
}
.assign-form select {
  padding: 6px 10px;
  border: 1px solid #ced4da;
  border-radius: 6px;
  font-size: 14px;
}
.assign-form button {
  background: var(--primary);
  color: #fff;
  border: none;
  border-radius: 6px;
  padding: 6px 12px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
}
.assign-form button:hover {
  background: var(--primary-dark);
}
</style>
</head>

<body>
<div class="vbs-wrapper">
  <h3>Received Service Bookings</h3>

  <?php
  /* ---------- select all caretakers ---------- */
  $caretakerList = [];
  $ctRes = $conn->query("SELECT caretaker_id, caretaker_name FROM tbl_caretaker WHERE caretaker_status = 1");
  while ($ct = $ctRes->fetch_assoc()) {
      $caretakerList[] = $ct;
  }

  /* ---------- select service bookings ---------- */
  $sel = "
      SELECT h.bookservicehead_id, h.bookservicehead_date, h.bookservicehead_fordate,
             h.bookservicehead_amount,
             u.user_name, u.user_email, u.user_contact,
             b.bookservicebody_id, b.bookservicebody_status, b.caretaker_id,
             s.service_name, s.service_price, s.service_photo,
             c.caretaker_name
      FROM tbl_bookservicehead h
      JOIN tbl_bookservicebody b ON h.bookservicehead_id = b.bookservicehead_id
      JOIN tbl_service s ON s.service_id = b.service_id
      JOIN tbl_user u ON u.user_id = h.user_id
      LEFT JOIN tbl_caretaker c ON c.caretaker_id = b.caretaker_id
      ORDER BY h.bookservicehead_id DESC
  ";

  $res = $conn->query($sel);
  if ($res->num_rows == 0) {
      echo "<p style='text-align:center;color:#666;'>No bookings found.</p>";
  } else {
      $i = 0;
      while ($row = $res->fetch_assoc()) {
          $i++;
          $currentStatus = $row['bookservicebody_status'];
  ?>
  <div class="vbs-card">
    <div class="vbs-header">
      <h4>Booking ID: #<?php echo $row['bookservicehead_id']; ?></h4>
      <p>
        <b>Customer:</b> <?php echo htmlspecialchars($row['user_name']); ?><br/>
        <b>Email:</b> <?php echo htmlspecialchars($row['user_email']); ?><br/>
        <b>Contact:</b> <?php echo htmlspecialchars($row['user_contact']); ?><br/>
        <b>Booking Date:</b> <?php echo htmlspecialchars($row['bookservicehead_date']); ?><br/>
        <b>Service Date:</b> <?php echo htmlspecialchars($row['bookservicehead_fordate']); ?>
      </p>

      <?php if (!empty($row['caretaker_name'])) { ?>
        <p><b>Assigned To:</b> <?php echo htmlspecialchars($row['caretaker_name']); ?></p>
      <?php } else { ?>
        <form method="post" class="assign-form">
          <input type="hidden" name="bookservicebody_id" value="<?php echo $row['bookservicebody_id']; ?>" />
          <input type="hidden" name="current_status" value="<?php echo $currentStatus; ?>" />
          <select name="caretaker_id" required>
            <option value="">Select Caretaker</option>
            <?php foreach ($caretakerList as $ct) { ?>
              <option value="<?php echo $ct['caretaker_id']; ?>"><?php echo htmlspecialchars($ct['caretaker_name']); ?></option>
            <?php } ?>
          </select>
          <button type="submit" name="assign_btn">Assign</button>
        </form>
      <?php } ?>
    </div>

    <table class="vbs-table">
      <tr>
        <th>Sl.No</th>
        <th>Service</th>
        <th>Photo</th>
        <th>Price</th>
        <th>Status</th>
      </tr>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo htmlspecialchars($row['service_name']); ?></td>
        <td class="vbs-photo">
          <img src="../Assets/Files/ServicePhotos/<?php echo htmlspecialchars($row['service_photo']); ?>" />
        </td>
        <td><?php echo htmlspecialchars($row['service_price']); ?> ₹</td>
        <td class="vbs-status
          <?php
            if ($currentStatus == 1) echo 'pending';
            elseif ($currentStatus == 2) echo 'accepted';
            elseif ($currentStatus == 3) echo 'started';
            elseif ($currentStatus == 4) echo 'completed';
          ?>">
          <?php
            if ($currentStatus == 1) echo "Pending";
            elseif ($currentStatus == 2) echo "Accepted";
            elseif ($currentStatus == 3) echo "Service Started";
            elseif ($currentStatus == 4) echo "Completed";
            else echo "Unknown";
          ?>
        </td>
        
      </tr>
    </table>

    <div class="vbs-total">
      Total Amount: ₹ <?php echo htmlspecialchars($row['bookservicehead_amount']); ?>
    </div>
  </div>
  <?php
      }
  }
  ?>
</div>
</body>
</html>

<?php include("Foot.php"); ?>
