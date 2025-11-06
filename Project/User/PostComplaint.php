<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");


if (isset($_POST['btn_submit'])) {
  $subject = $_POST['txt_subject'];
  $complaint = $_POST['txt_complaint'];

  $insqry = "INSERT INTO tbl_complaint(complaint_title, complaint_content, user_id) 
             VALUES('" . $subject . "','" . $complaint . "','" . $_SESSION['uid'] . "')";
  if ($conn->query($insqry)) {
    ?>
    <script>
      alert("Inserted Successfully");
      window.location = "PostComplaint.php";
    </script>
    <?php
  }
}

if (isset($_GET['did'])) {
  $delqury = "DELETE FROM tbl_complaint WHERE complaint_id='" . $_GET['did'] . "'";
  if ($conn->query($delqury)) {
    ?>
    <script>
      alert("Deleted Successfully");
      window.location = "PostComplaint.php";
    </script>
    <?php
  }
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Post Complaint</title>

<style>
/* 🌟 Unique Custom Class for Complaint Page */
.complaint-form-box {
  width: 600px;
  margin: 60px auto;
  padding: 25px 30px;
  background: #ffffff;
  border-radius: 12px;
  box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
  font-family: 'Poppins', sans-serif;
}

.complaint-form-box h2 {
  text-align: center;
  margin-bottom: 25px;
  color: #333;
}

.complaint-form-box table {
  width: 100%;
  border-collapse: collapse;
  margin-bottom: 20px;
}

.complaint-form-box td {
  padding: 10px;
  font-size: 15px;
  color: #333;
}

.complaint-form-box input[type="text"],
.complaint-form-box textarea {
  width: 95%;
  padding: 8px;
  border-radius: 6px;
  border: 1px solid #ccc;
  outline: none;
  transition: 0.3s;
}

.complaint-form-box input[type="text"]:focus,
.complaint-form-box textarea:focus {
  border-color: #007bff;
  box-shadow: 0 0 5px rgba(0,123,255,0.3);
}

.complaint-form-box input[type="submit"] {
  background: #007bff;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 8px 18px;
  cursor: pointer;
  font-size: 14px;
  margin-right: 8px;
  transition: 0.3s;
}

.complaint-form-box input[type="submit"]:hover {
  background: #0056b3;
}

/* Complaint Table */
.complaint-form-box .complaint-table {
  border-collapse: collapse;
  width: 100%;
  font-size: 14px;
}

.complaint-form-box .complaint-table th {
  background-color: #007bff;
  color: white;
  padding: 10px;
  text-align: left;
}

.complaint-form-box .complaint-table td {
  border-bottom: 1px solid #ddd;
  padding: 8px;
}

.complaint-form-box .complaint-table a {
  color: #dc3545;
  text-decoration: none;
  font-weight: 500;
}

.complaint-form-box .complaint-table a:hover {
  text-decoration: underline;
}
</style>
</head>

<body>
  <div class="complaint-form-box">
    <h2>Post Your Complaint</h2>
    <form id="form1" name="form1" method="post" action="">
      <table border="0">
        <tr>
          <td>Subject</td>
          <td>
            <input required type="text" name="txt_subject" id="txt_subject"
              title="Subject allows only alphabets and must start with a capital letter"
              pattern="^[A-Z][a-zA-Z ]*$" />
          </td>
        </tr>
        <tr>
          <td>Complaint</td>
          <td>
            <textarea required name="txt_complaint" id="txt_complaint" cols="45" rows="5"></textarea>
          </td>
        </tr>
        <tr>
          <td colspan="2" align="center">
            <input type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            <input type="reset" name="btn_cancel" id="btn_cancel" value="Cancel" />
          </td>
        </tr>
      </table>

      <table class="complaint-table">
        <tr>
          <th>Sl No</th>
          <th>Subject</th>
          <th>Complaint</th>
          <th>Action</th>
        </tr>
        <?php
        $selqry = "SELECT * FROM tbl_complaint WHERE user_id='" . $_SESSION['uid'] . "'";
        $result = $conn->query($selqry);
        $i = 0;
        while ($data = $result->fetch_assoc()) {
          $i++;
        ?>
          <tr>
            <td><?php echo $i; ?></td>
            <td><?php echo htmlspecialchars($data['complaint_title']); ?></td>
            <td><?php echo htmlspecialchars($data['complaint_content']); ?></td>
            <td><a href="PostComplaint.php?did=<?php echo $data['complaint_id']; ?>">Delete</a></td>
          </tr>
        <?php } ?>
      </table>
    </form>
  </div>
</body>
</html>
<?php include("Foot.php"); ?>