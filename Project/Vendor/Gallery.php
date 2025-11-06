<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

/* -------------- INSERT / UPDATE -------------- */
if(isset($_POST['btn_submit']))
{
    $pid   = $_GET['pid'] ?? 0;              // product id from url
    $hid   = $_POST['hid_id'] ?? 0;          // 0 = new record

    /* ---- file upload ---- */
    $galleryFile = $oldFile = $_POST['old_file'] ?? '';
    if(isset($_FILES['file_file']['name']) && $_FILES['file_file']['error']==0){
        $galleryFile = $_FILES['file_file']['name'];
        move_uploaded_file($_FILES['file_file']['tmp_name'],
                            "../Assets/Files/Gallery/".$galleryFile);
    }

    if($hid)      // update
        $qry = "UPDATE tbl_gallery 
                SET gallery_file='".$galleryFile."' 
                WHERE gallery_id='".$hid."' AND product_id='".$pid."'";
    else          // insert
        $qry = "INSERT INTO tbl_gallery(gallery_file,product_id)
                VALUES('".$galleryFile."','".$pid."')";

    if($conn->query($qry)){
        echo "<script>alert('Saved');window.location='Gallery.php?pid=".$pid."';</script>";
    }
}

/* -------------- DELETE -------------- */
if(isset($_GET['did'])){
    $del = "DELETE FROM tbl_gallery WHERE gallery_id='".$_GET['did']."'";
    if($conn->query($del)){
        echo "<script>alert('Deleted');window.location='Gallery.php?pid=".$_GET['pid']."';</script>";
    }
}

/* -------------- EDIT FILL -------------- */
$editFile = $editId = "";
if(isset($_GET['eid'])){
    $sel = "SELECT * FROM tbl_gallery WHERE gallery_id='".$_GET['eid']."'";
    $res = $conn->query($sel);
    if($row=$res->fetch_assoc()){
        $editFile = $row['gallery_file'];
        $editId   = $row['gallery_id'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Product Gallery</title>
</head>
<body>


<form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
<table width="300" border="1">
  <tr>
    <td>Gallery Image</td>
    <td>
        <input type="file" name="file_file" id="file_file"/>
        <?php if($editFile){ ?>
            <img src="../Assets/Files/Gallery/<?php echo $editFile; ?>" width="100"/>
            <input type="hidden" name="old_file" value="<?php echo $editFile; ?>"/>
        <?php } ?>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
        <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
        <input type="submit" name="btn_submit" id="btn_submit"
               value="<?php echo $editId?'Update':'Submit'; ?>"/>
    </td>
  </tr>
</table>
</form>

<br/>
<table width="500" border="1">
  <tr>
    <th>SLNO</th>
    <th>Image</th>
    <th>Action</th>
  </tr>
<?php
  $pid = $_GET['pid'] ?? 0;
  $sel = "SELECT * FROM tbl_gallery WHERE product_id='".$pid."' ORDER BY gallery_id DESC";
  $res = $conn->query($sel);
  $i=0;
  while($row=$res->fetch_assoc()){
      $i++;
?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><img src="../Assets/Files/Gallery/<?php echo $row['gallery_file']; ?>" width="150"/></td>
    <td>
        <a href="Gallery.php?eid=<?php echo $row['gallery_id'];?>&pid=<?php echo $pid;?>">Edit</a> |
        <a href="Gallery.php?did=<?php echo $row['gallery_id'];?>&pid=<?php echo $pid;?>"
           onclick="return confirm('Delete this image?');">Delete</a>
    </td>
  </tr>
<?php } ?>
</table>

</body>
</html>

<?php include("Foot.php"); ?>
