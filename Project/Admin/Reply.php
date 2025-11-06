<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

if(isset($_POST['btn_submit']))
{
    $Reply=$_POST['txt_reply'];
      
    $upqury="update tbl_complaint set complaint_reply ='".$Reply."',complaint_status=1 where complaint_id='".$_GET['cid']."'";
    if($conn->query($upqury))
    {
        ?>
        <script>
        alert("Replied successfully");
        window.location="ViewComplaint.php";
        </script>
        <?php
    }
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Reply to Complaint</title>

<!-- ======= MODERN STYLING ======= -->
<style>
/* Unique namespace */
.cr-wrapper {
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --muted     : #6c757d;
    --radius    : 16px;
    --shadow    : 0 10px 35px rgba(0,0,0,.08);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.cr-wrapper * {
    box-sizing: border-box;
    font-family: var(--font);
}
.cr-wrapper {
    background: #f5f7fb;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
}

.cr-card {
    background: #fff;
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    padding: 35px 40px;
    width: 100%;
    max-width: 550px;
}

.cr-title {
    font-size: 24px;
    font-weight: 600;
    color: #111;
    text-align: center;
    margin-bottom: 25px;
}

.cr-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 25px;
}

.cr-table td {
    padding: 12px 10px;
    border-bottom: 1px solid #f0f0f0;
    vertical-align: top;
}

.cr-table td:first-child {
    font-weight: 500;
    color: #333;
    width: 35%;
}

.cr-table td:last-child {
    color: #222;
}

.cr-table textarea {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    resize: vertical;
    font-size: 15px;
    transition: .25s;
}

.cr-table textarea:focus {
    border-color: var(--primary);
    box-shadow: 0 0 6px rgba(13,110,253,0.3);
    outline: none;
}

.cr-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
    margin-top: 20px;
}

.cr-btn {
    padding: 10px 28px;
    border-radius: 8px;
    border: none;
    font-size: 15px;
    font-weight: 500;
    cursor: pointer;
    transition: .25s;
}

.cr-btn-submit {
    background: var(--primary);
    color: #fff;
}
.cr-btn-submit:hover {
    background: var(--primary-h);
}

.cr-btn-cancel {
    background: #e9ecef;
    color: #212529;
}
.cr-btn-cancel:hover {
    background: #dee2e6;
}
</style>

</head>
<body>
<div class="cr-wrapper">
  <div class="cr-card">
    <div class="cr-title">Reply to Complaint</div>

    <form id="form1" name="form1" method="post" action="">
      <?php
        $sel="select * from tbl_complaint where complaint_id='".$_GET['cid']."'";
        $row=$conn->query($sel);
        $data=$row->fetch_assoc();
      ?>
      <table class="cr-table">
        <tr>
          <td>Subject</td>
          <td><?php echo $data['complaint_title']; ?></td>
        </tr>
        <tr>
          <td>Complaint</td>
          <td><?php echo $data['complaint_content']; ?></td>
        </tr>
        <tr>
          <td>Reply</td>
          <td>
            <textarea name="txt_reply" id="txt_reply" cols="45" rows="5" required></textarea>
          </td>
        </tr>
      </table>

      <div class="cr-actions">
        <input type="submit" name="btn_submit" id="btn_submit" value="Submit" class="cr-btn cr-btn-submit" />
        <input type="button" name="btn_cancel" id="btn_cancel" value="Cancel" class="cr-btn cr-btn-cancel" onclick="window.location='ViewComplaint.php'" />
      </div>
    </form>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>
