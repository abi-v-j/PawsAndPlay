<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
if(isset($_POST['btn_submit']))
 
   $data=$_POST['date'];
{ 
  $insqry=" insert into tbl_bookservicehead(user_id,date) values('".$_SESSION['uid']."','".$date."')";
  if($conn->query($insqry))
  {
	  ?>
	  <script>
	  alert("Inserted");
	  window.location="Bookservicehead.php";
      </script>
      <?php
  }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
</head>

<body>
<form id="form1" name="form1" method="post" action="">
  <table width="200" border="1">
    <tr>
      <td width="35" height="30">Date</td>
      <td width="149"><label for="txt_date"></label>
      <input required type="text" name="txt_date" id="txt_date" /></td>
    </tr>
    <tr>
      <td colspan="2"><div align="center">
        <input required type="submit" name="btn_submit" id="btn_submit" value="Submit" />
      </div></td>
    </tr>
  </table>
</form>

</body>
</html>
<?php include("Foot.php"); ?>