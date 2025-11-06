<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$selqry = "select * from tbl_user u inner join tbl_place p on u.place_id=p.place_id inner join tbl_district d on p.district_id=d.district_id where user_id='" . $_SESSION['uid'] . "'";
$result = $conn->query($selqry);
$data = $result->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>User Profile</title>

<style>
/* Unique class for this page */
.profile-container {
  width: 350px;
  margin: 50px auto;
  font-family: "Poppins", sans-serif;
  background: #fdfdfd;
  border-radius: 12px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  padding: 20px;
}

.profile-container table {
  width: 100%;
  border-collapse: collapse;
}

.profile-container img {
  width: 100%;
  border-radius: 10px;
  margin-bottom: 15px;
}

.profile-container td {
  padding: 10px 8px;
  border-bottom: 1px solid #ddd;
  color: #333;
  font-size: 15px;
}

.profile-container td:first-child {
  font-weight: 600;
  width: 35%;
  color: #555;
}

.profile-container a {
  display: inline-block;
  margin: 8px 5px;
  padding: 8px 15px;
  text-decoration: none;
  color: #fff;
  background-color: #007bff;
  border-radius: 5px;
  font-size: 14px;
  transition: 0.3s;
}

.profile-container a:hover {
  background-color: #0056b3;
}
</style>
</head>

<body>
<form id="form1" name="form1" method="post">
  <div class="profile-container">
    <table border="0">
      <tr>
        <td align="center" colspan="2">
          <img src="../Assets/files/userphotos/<?php echo $data["user_photo"]; ?>" alt="User Photo">
        </td>
      </tr>
      <tr>
        <td>Name</td>
        <td><?php echo $data['user_name'] ?></td>
      </tr>
      <tr>
        <td>Email</td>
        <td><?php echo $data['user_email'] ?></td>
      </tr>
      <tr>
        <td>Contact</td>
        <td><?php echo $data['user_contact'] ?></td>
      </tr>
      <tr>
        <td>Password</td>
        <td><?php echo $data['user_password'] ?></td>
      </tr>
      <tr>
        <td>Address</td>
        <td><?php echo $data['user_address'] ?></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <a href="EditProfile.php">Edit Profile</a>
          <a href="ChangePassword.php">Change Password</a>
        </td>
      </tr>
    </table>
  </div>
</form>
</body>
</html>
<?php include("Foot.php"); ?>
