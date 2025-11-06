<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

/* -------- ACCEPT VENDOR -------- */
if (isset($_GET['aid'])) {
    $vendor_id = $_GET['aid'];
    $upQry = "UPDATE tbl_vendor SET vendor_status = 1 WHERE vendor_id = '" . $vendor_id . "'";
    if ($conn->query($upQry)) {
        echo "<script>alert('Vendor Verified Successfully');
              window.location = 'VendorVerification.php';</script>";
    }
}

/* -------- REJECT VENDOR -------- */
if (isset($_GET['rid'])) {
    $vendor_id = $_GET['rid'];
    $upQry = "UPDATE tbl_vendor SET vendor_status = 2 WHERE vendor_id = '" . $vendor_id . "'";
    if ($conn->query($upQry)) {
        echo "<script>alert('Vendor Rejected Successfully');
              window.location = 'VendorVerification.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Vendor Verification</title>

<!-- ========= PREMIUM STYLING ========= -->
<style>
/* unique namespace */
.vv-wrapper {
  --primary: #0d6efd;
  --primary-h: #0b5ed7;
  --danger: #dc3545;
  --success: #198754;
  --muted: #6c757d;
  --radius: 14px;
  --shadow: 0 10px 30px rgba(0,0,0,0.08);
  --font: "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}

.vv-wrapper * { box-sizing: border-box; font-family: var(--font); }

.vv-wrapper {
  background: #f6f8fb;
  padding: 40px 20px;
  min-height: 100vh;
}

.vv-container {
  max-width: 1100px;
  background: #fff;
  margin: 0 auto 40px;
  padding: 30px;
  border-radius: var(--radius);
  box-shadow: var(--shadow);
}

.vv-title {
  text-align: center;
  font-size: 24px;
  font-weight: 600;
  color: #111;
  margin-bottom: 25px;
}

/* Table styling */
.vv-table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 25px;
}

.vv-table th, .vv-table td {
  padding: 12px 15px;
  border-bottom: 1px solid #f1f3f5;
  text-align: center;
  vertical-align: middle;
}

.vv-table th {
  background: var(--primary);
  color: #fff;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 14px;
}

.vv-table tr:nth-child(even) {
  background: #f9fbff;
}

.vv-table img {
  width: 80px;
  height: 80px;
  border-radius: 8px;
  object-fit: cover;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Action buttons */
.vv-btn {
  display: inline-block;
  padding: 7px 14px;
  border-radius: 6px;
  color: #fff;
  font-size: 14px;
  font-weight: 500;
  text-decoration: none;
  transition: 0.25s;
}

.vv-btn-accept {
  background: var(--success);
}

.vv-btn-accept:hover {
  background: #157347;
}

.vv-btn-reject {
  background: var(--danger);
}

.vv-btn-reject:hover {
  background: #bb2d3b;
}

/* Responsive */
@media(max-width: 768px){
  .vv-table th, .vv-table td {
    font-size: 13px;
    padding: 8px;
  }
  .vv-table img {
    width: 60px;
    height: 60px;
  }
  .vv-container {
    padding: 20px;
  }
  .vv-title {
    font-size: 20px;
  }
}
</style>

</head>
<body>
<div class="vv-wrapper">

  <!-- Pending Vendors -->
  <div class="vv-container">
    <div class="vv-title">Pending Vendor Verifications</div>
    <table class="vv-table">
      <tr>
        <th>SI.NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>District</th>
        <th>Place</th>
        <th>Photo</th>
        <th>Proof</th>
        <th>Action</th>
      </tr>
      <?php
      $selQry = "SELECT * FROM tbl_vendor v
                 INNER JOIN tbl_place p ON v.place_id = p.place_id 
                 INNER JOIN tbl_district d ON p.district_id = d.district_id 
                 WHERE v.vendor_status = 0";
      $i = 0;
      $row = $conn->query($selQry);
      while ($data = $row->fetch_assoc()) {
          $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['vendor_name']; ?></td>
        <td><?php echo $data['vendor_email']; ?></td>
        <td><?php echo $data['vendor_address']; ?></td>
        <td><?php echo $data['district_name']; ?></td>
        <td><?php echo $data['place_name']; ?></td>
        <td><img src="../Assets/Files/Vendor/Photo/<?php echo $data['vendor_photo']; ?>" /></td>
        <td><img src="../Assets/Files/Vendor/Proof/<?php echo $data['vendor_proof']; ?>" /></td>
        <td>
          <a href="VendorVerification.php?aid=<?php echo $data['vendor_id']; ?>"
             onclick="return confirm('Accept this vendor?');"
             class="vv-btn vv-btn-accept">Accept</a>
          <a href="VendorVerification.php?rid=<?php echo $data['vendor_id']; ?>"
             onclick="return confirm('Reject this vendor?');"
             class="vv-btn vv-btn-reject">Reject</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <!-- Accepted Vendors -->
  <div class="vv-container">
    <div class="vv-title">Accepted Vendors</div>
    <table class="vv-table">
      <tr>
        <th>SI.NO</th><th>Name</th><th>Email</th>
        <th>Address</th><th>District</th><th>Place</th><th>Photo</th>
      </tr>
      <?php
      $selQryAccepted = "SELECT * FROM tbl_vendor v
                         INNER JOIN tbl_place p ON v.place_id = p.place_id 
                         INNER JOIN tbl_district d ON p.district_id = d.district_id 
                         WHERE v.vendor_status = 1";
      $j = 0;
      $rowAccepted = $conn->query($selQryAccepted);
      while ($dataAccepted = $rowAccepted->fetch_assoc()) {
          $j++;
      ?>
      <tr>
        <td><?php echo $j; ?></td>
        <td><?php echo $dataAccepted['vendor_name']; ?></td>
        <td><?php echo $dataAccepted['vendor_email']; ?></td>
        <td><?php echo $dataAccepted['vendor_address']; ?></td>
        <td><?php echo $dataAccepted['district_name']; ?></td>
        <td><?php echo $dataAccepted['place_name']; ?></td>
        <td><img src="../Assets/Files/Vendor/Photo/<?php echo $dataAccepted['vendor_photo']; ?>" /></td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <!-- Rejected Vendors -->
  <div class="vv-container">
    <div class="vv-title">Rejected Vendors</div>
    <table class="vv-table">
      <tr>
        <th>SI.NO</th><th>Name</th><th>Email</th>
        <th>Address</th><th>District</th><th>Place</th><th>Photo</th>
      </tr>
      <?php
      $selQryRejected = "SELECT * FROM tbl_vendor v
                         INNER JOIN tbl_place p ON v.place_id = p.place_id 
                         INNER JOIN tbl_district d ON p.district_id = d.district_id 
                         WHERE v.vendor_status = 2";
      $k = 0;
      $rowRejected = $conn->query($selQryRejected);
      while ($dataRejected = $rowRejected->fetch_assoc()) {
          $k++;
      ?>
      <tr>
        <td><?php echo $k; ?></td>
        <td><?php echo $dataRejected['vendor_name']; ?></td>
        <td><?php echo $dataRejected['vendor_email']; ?></td>
        <td><?php echo $dataRejected['vendor_address']; ?></td>
        <td><?php echo $dataRejected['district_name']; ?></td>
        <td><?php echo $dataRejected['place_name']; ?></td>
        <td><img src="../Assets/Files/Vendor/Photo/<?php echo $dataRejected['vendor_photo']; ?>" /></td>
      </tr>
      <?php } ?>
    </table>
  </div>

</div>
</body>
</html>
<?php include("Foot.php"); ?>
