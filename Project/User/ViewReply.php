<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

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
      <td>SL.NO</td>
      <td>Subject</td>
      <td>Content</td>
      <td>Reply</td>
    </tr>
          <?php
  $selqry="select *from tbl_complaint";
  $result=$conn->query($selqry);
  $i=0;
  while($data=$result->fetch_assoc())
  {
	  $i++;
	  ?>
    <tr>
    <td><?php echo $i ?></td>
    <td><?php echo $data["complaint_title"]?></td>
    <td><?php echo $data["complaint_content"]?></td>
    <td><?php echo $data["complaint_reply"]?></td>

  </tr>
  <?php
  }
  ?>
  </table>
</form>
</body>
</html>
<?php include("Foot.php"); ?>