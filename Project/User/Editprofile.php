<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$selqry = "SELECT * FROM tbl_user u 
INNER JOIN tbl_place p ON u.place_id = p.place_id 
INNER JOIN tbl_district d ON p.district_id = d.district_id 
WHERE user_id = " . $_SESSION['uid'];
$result = $conn->query($selqry);
$data = $result->fetch_assoc();
?>  
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Edit Profile</title>

<style>
/* 🔹 Unique Class for this Page */
.edit-profile-box {
  width: 400px;
  margin: 50px auto;
  padding: 25px 30px;
  background-color: #ffffff;
  border-radius: 12px;
  box-shadow: 0px 4px 15px rgba(0,0,0,0.1);
  font-family: 'Poppins', sans-serif;
}

.edit-profile-box h2 {
  text-align: center;
  margin-bottom: 20px;
  color: #333;
}

.edit-profile-box table {
  width: 100%;
  border-collapse: collapse;
}

.edit-profile-box td {
  padding: 10px 5px;
  font-size: 15px;
  color: #333;
}

.edit-profile-box input[type="text"],
.edit-profile-box textarea {
  width: 95%;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 6px;
  outline: none;
  transition: 0.3s;
}

.edit-profile-box input[type="text"]:focus,
.edit-profile-box textarea:focus {
  border-color: #007bff;
  box-shadow: 0 0 4px rgba(0,123,255,0.3);
}

.edit-profile-box input[type="submit"] {
  background: #007bff;
  color: white;
  border: none;
  border-radius: 6px;
  padding: 10px 20px;
  cursor: pointer;
  font-size: 15px;
  transition: 0.3s;
}

.edit-profile-box input[type="submit"]:hover {
  background: #0056b3;
}
</style>
</head>

<body>
  <div class="edit-profile-box">
    <h2>Edit Profile</h2>
    <form id="form1" name="form1" method="post" action="">
      <table border="0">
        <tr>
          <td>Name</td>
          <td>
            <input required type="text" name="txt_name" id="txt_name"
              title="Name allows only alphabets, spaces, and must start with a capital letter"
              pattern="^[A-Z][a-zA-Z ]*$"
              value="<?php echo htmlspecialchars($data['user_name']); ?>" />
          </td>
        </tr>
        <tr>
          <td>Email</td>
          <td>
            <input required type="email" name="txt_email" id="txt_email"
              value="<?php echo htmlspecialchars($data['user_email']); ?>" />
          </td>
        </tr>
        <tr>
          <td>Contact</td>
          <td>
            <input required type="text" name="txt_contact" id="txt_contact"
              pattern="[7-9]{1}[0-9]{9}"
              title="Phone number must start with 7-9 and contain 10 digits"
              value="<?php echo htmlspecialchars($data['user_contact']); ?>" />
          </td>
        </tr>
        <tr>
          <td>Address</td>
          <td>
            <textarea name="txt_address2" id="txt_address2" cols="40" rows="4"><?php echo htmlspecialchars($data['user_address']); ?></textarea>
          </td>
        </tr>
        <tr>
          <td colspan="2" align="center">
            <input type="submit" name="btn_update" id="btn_update" value="Update" />
          </td>
        </tr>
      </table>
    </form>
  </div>
</body>
</html>
<?php include("Foot.php"); ?>