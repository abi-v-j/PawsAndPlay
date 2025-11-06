<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

/* -------- ACCEPT CARE-TAKER -------- */
if (isset($_GET['aid'])) {
    $upQry = "UPDATE tbl_caretaker SET caretaker_status = 1 WHERE caretaker_id = '" . $_GET['aid'] . "'";
    if ($conn->query($upQry)) {
        echo "<script>alert('Updated successfully');
              window.location = 'VerifyCaretaker.php';</script>";
    }
}

/* -------- REJECT CARE-TAKER -------- */
if (isset($_GET['rid'])) {
    $upQry = "UPDATE tbl_caretaker SET caretaker_status = 2 WHERE caretaker_id = '" . $_GET['rid'] . "'";
    if ($conn->query($upQry)) {
        echo "<script>alert('Updated successfully');
              window.location = 'VerifyCaretaker.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Verify Care-taker</title>

<!-- ========= Premium Styling ========= -->
<style>
/* Unique namespace */
.vc-wrapper{
    --primary: #0d6efd;
    --primary-h: #0b5ed7;
    --success: #28a745;
    --danger: #dc3545;
    --bg: #f6f8fc;
    --card-bg: #fff;
    --radius: 14px;
    --shadow: 0 10px 30px rgba(0,0,0,0.08);
    --font: "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.vc-wrapper *{box-sizing:border-box;font-family:var(--font);}
.vc-wrapper{
    min-height:100vh;
    background:var(--bg);
    padding:40px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
    gap:40px;
}

/* Card Layout */
.vc-card{
    width:100%;
    max-width:1100px;
    background:var(--card-bg);
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:35px 30px;
}
.vc-title{
    font-size:24px;
    font-weight:600;
    color:#111;
    text-align:center;
    margin-bottom:25px;
    text-transform:uppercase;
    letter-spacing:0.5px;
}

/* Table */
.vc-table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:var(--radius);
}
.vc-table th, .vc-table td{
    padding:12px 14px;
    text-align:center;
    border-bottom:1px solid #f0f0f0;
}
.vc-table th{
    background:var(--primary);
    color:#fff;
    font-weight:600;
}
.vc-table tr:nth-child(even){
    background:#f9fbff;
}
.vc-table img{
    border-radius:8px;
    border:1px solid #ddd;
    box-shadow:0 2px 6px rgba(0,0,0,0.1);
}

/* Action buttons */
.vc-table a{
    display:inline-block;
    margin:0 4px;
    padding:6px 12px;
    border-radius:6px;
    color:#fff;
    font-size:14px;
    font-weight:500;
    transition:0.25s;
    text-decoration:none;
}
.vc-accept{background:var(--success);}
.vc-accept:hover{background:#218838;}
.vc-reject{background:var(--danger);}
.vc-reject:hover{background:#c82333;}

/* Responsive */
@media (max-width: 768px){
    .vc-table th, .vc-table td{font-size:13px;padding:8px;}
    .vc-title{font-size:20px;}
    .vc-card{padding:20px;}
}
</style>
</head>
<body>
<div class="vc-wrapper">

  <!-- Pending Caretakers -->
  <div class="vc-card">
    <div class="vc-title">Pending Care-taker Verifications</div>
    <table class="vc-table">
      <tr>
        <th>SL.NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Photo</th>
        <th>Proof</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>
      <?php
      $selQry = "SELECT * FROM tbl_caretaker c
                INNER JOIN tbl_place p ON c.place_id = p.place_id 
                INNER JOIN tbl_district d ON p.district_id = d.district_id 
                WHERE c.caretaker_status = 0
                ORDER BY c.caretaker_name";
      $i = 0;
      $result = $conn->query($selQry);
      while ($data = $result->fetch_assoc()) {
          $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data['caretaker_name']; ?></td>
        <td><?php echo $data['caretaker_email']; ?></td>
        <td><?php echo $data['caretaker_address']; ?></td>
        <td><img src="../Assets/Files/Caretakerphotos/<?php echo $data['caretaker_photo']; ?>" width="100"/></td>
        <td><img src="../Assets/Files/Caretakerproof/<?php echo $data['caretaker_proof']; ?>" width="100"/></td>
        <td><?php echo $data['district_name']; ?></td>
        <td><?php echo $data['place_name']; ?></td>
        <td>
          <a class="vc-accept" href="VerifyCaretaker.php?aid=<?php echo $data['caretaker_id']; ?>" onclick="return confirm('Accept this care-taker?');">Accept</a>
          <a class="vc-reject" href="VerifyCaretaker.php?rid=<?php echo $data['caretaker_id']; ?>" onclick="return confirm('Reject this care-taker?');">Reject</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <!-- Accepted Caretakers -->
  <div class="vc-card">
    <div class="vc-title">Accepted Care-takers</div>
    <table class="vc-table">
      <tr>
        <th>SL.NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Photo</th>
        <th>District</th>
        <th>Place</th>
      </tr>
      <?php
      $selAcc = "SELECT * FROM tbl_caretaker c
                INNER JOIN tbl_place p ON c.place_id = p.place_id 
                INNER JOIN tbl_district d ON p.district_id = d.district_id 
                WHERE c.caretaker_status = 1
                ORDER BY c.caretaker_name";
      $j = 0;
      $resAcc = $conn->query($selAcc);
      while ($dAcc = $resAcc->fetch_assoc()) {
          $j++;
      ?>
      <tr>
        <td><?php echo $j; ?></td>
        <td><?php echo $dAcc['caretaker_name']; ?></td>
        <td><?php echo $dAcc['caretaker_email']; ?></td>
        <td><?php echo $dAcc['caretaker_address']; ?></td>
        <td><img src="../Assets/Files/Caretakerphotos/<?php echo $dAcc['caretaker_photo']; ?>" width="90"/></td>
        <td><?php echo $dAcc['district_name']; ?></td>
        <td><?php echo $dAcc['place_name']; ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <!-- Rejected Caretakers -->
  <div class="vc-card">
    <div class="vc-title">Rejected Care-takers</div>
    <table class="vc-table">
      <tr>
        <th>SL.NO</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Photo</th>
        <th>District</th>
        <th>Place</th>
      </tr>
      <?php
      $selRej = "SELECT * FROM tbl_caretaker c
                INNER JOIN tbl_place p ON c.place_id = p.place_id 
                INNER JOIN tbl_district d ON p.district_id = d.district_id 
                WHERE c.caretaker_status = 2
                ORDER BY c.caretaker_name";
      $k = 0;
      $resRej = $conn->query($selRej);
      while ($dRej = $resRej->fetch_assoc()) {
          $k++;
      ?>
      <tr>
        <td><?php echo $k; ?></td>
        <td><?php echo $dRej['caretaker_name']; ?></td>
        <td><?php echo $dRej['caretaker_email']; ?></td>
        <td><?php echo $dRej['caretaker_address']; ?></td>
        <td><img src="../Assets/Files/Caretakerphotos/<?php echo $dRej['caretaker_photo']; ?>" width="90"/></td>
        <td><?php echo $dRej['district_name']; ?></td>
        <td><?php echo $dRej['place_name']; ?></td>
      </tr>
      <?php } ?>
    </table>
  </div>

</div>
</body>
</html>
<?php include("Foot.php"); ?>
