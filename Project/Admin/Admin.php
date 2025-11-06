<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
if(isset($_POST['btn_submit2']))
{
  $adminName=$_POST['txt_Name'];
  $adminEmail=$_POST['txt_Email'];
  $adminPassword=$_POST['txt_password'];
	
	$insqry="insert into tbl_admin(admin_name,admin_email,admin_password) values('".$adminName."','".$adminEmail."','".$adminPassword."')";
	
	if($conn->query($insqry))
	{
		?>
        <script>
        	alert("Inserted");
			window.location="Admin.php";
        </script>
        <?php
	}
}
if (isset($_GET["did"]))
{
	$delqury="delete from tbl_admin where admin_id=".$_GET["did"];
	if($conn->query($delqury))
	{
		?>
        <script>
		alert("Deleted");
		window.location="Admin.php";
		</script>
        <?php
	}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Untitled Document</title>
</head>
<body>
<form action="" method="post">
<table width="200" border="1">
  <tr>
    <td>Name</td>
    <td><label for="txt_Name"></label>
      <input required type="text" name="txt_Name" id="txt_Name" title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter" pattern="^[A-Z]+[a-zA-Z ]*$"/></td>
  </tr>
  <tr>
    <td>Email</td>
    <td><label for="txt_Email"></label>
      <input required type="email" name="txt_Email" id="txt_Email" /></td>
  </tr>
  <tr>
    <td>Password</td>
    <td><div align="center">
      <label for="txt_password2"></label>
      <input required type="password" name="txt_password" id="txt_password2" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"/>
    </div></td>
  </tr>
  <tr>
    <td colspan="2"><div align="center">
      <input type="submit" name="btn_submit2" id="btn_submit2" value="Submit"/>
    </div></td>
  </tr>
</table>
</form>
<table width="200" border="1">
  <tr>
    <td>SLNO</td>
    <td>Admin Name</td>
    <td>Email</td>
    <td>Password</td>
    <td>Action</td>
  </tr>
<?php
  $selqry="select * from tbl_admin";
  $result=$conn->query($selqry);
  $i=0;
  while($data=$result->fetch_assoc())
  {
	  $i++;
?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $data["admin_name"]; ?></td>
    <td><?php echo $data["admin_email"]; ?></td>
    <td><?php echo $data["admin_password"]; ?></td>
    <td><a href="Admin.php?did=<?php echo $data["admin_id"]; ?>">Delete</a></td>
  </tr>
<?php
  }
?>
</table>
</body>
</html>
<?php include("Foot.php"); ?>
