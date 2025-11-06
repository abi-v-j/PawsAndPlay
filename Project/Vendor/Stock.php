<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

/* ----------- INSERT / UPDATE ------------ */
if(isset($_POST['btn_submit']))
{
    $qty   = trim($_POST['txt_quantity']);
    $pid   = $_GET['pid'] ?? 0;          // product id from query string
    $hid   = $_POST['hid_id'] ?? 0;      // 0 = new record

    /* ---- duplication check (same product & same quantity today) ---- */
    $dup = "SELECT stock_id FROM tbl_stock 
            WHERE stock_quantity='".$qty."' 
              AND product_id='".$pid."' 
              AND stock_date=CURDATE()";
    if($hid) $dup .= " AND stock_id !='".$hid."'";
    if($conn->query($dup)->num_rows){
        echo "<script>alert('This quantity already added today');</script>";
    }
    else{
        if($hid)      // update
            $qry = "UPDATE tbl_stock 
                    SET stock_quantity='".$qty."', stock_date=CURDATE() 
                    WHERE stock_id='".$hid."'";
        else          // insert
            $qry = "INSERT INTO tbl_stock(stock_quantity, stock_date, product_id)
                    VALUES('".$qty."', CURDATE(), '".$pid."')";

        if($conn->query($qry)){
            echo "<script>alert('Saved');window.location='Stock.php?pid=".$pid."';</script>";
        }
    }
}

/* ----------- DELETE ------------ */
if(isset($_GET['did'])){
    $del = "DELETE FROM tbl_stock WHERE stock_id='".$_GET['did']."'";
    if($conn->query($del)){
        echo "<script>alert('Deleted');window.location='Stock.php?pid=".$_GET['pid']."';</script>";
    }
}

/* ----------- EDIT FILL ------------ */
$editQty = $editId = "";
if(isset($_GET['eid'])){
    $sel = "SELECT * FROM tbl_stock WHERE stock_id='".$_GET['eid']."'";
    $res = $conn->query($sel);
    if($row=$res->fetch_assoc()){
        $editQty = $row['stock_quantity'];
        $editId  = $row['stock_id'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Stock Manager</title>
</head>
<body>

<h3>Manage Stock for Product ID: <?php echo $_GET['pid'] ?? 'N/A'; ?></h3>

<form id="form1" name="form1" method="post" action="">
<table width="300" border="1">
  <tr>
    <td>Quantity</td>
    <td>
        <input required type="number" name="txt_quantity" id="txt_quantity"
               value="<?php echo $editQty; ?>" min="1"/>
        <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
    </td>
  </tr>
  <tr>
    <td colspan="2" align="center">
        <input type="submit" name="btn_submit" id="btn_submit"
               value="<?php echo $editId?'Update':'Submit'; ?>"/>
    </td>
  </tr>
</table>
</form>

<br/>
<table width="400" border="1">
  <tr>
    <th>SLNO</th>
    <th>Stock Quantity</th>
    <th>Date</th>
    <th>Action</th>
  </tr>
<?php
  $pid = $_GET['pid'] ?? 0;
  $sel = "SELECT * FROM tbl_stock WHERE product_id='".$pid."' ORDER BY stock_date DESC";
  $res = $conn->query($sel);
  $i=0;
  while($row=$res->fetch_assoc()){
      $i++;
?>
  <tr>
    <td><?php echo $i; ?></td>
    <td><?php echo $row['stock_quantity']; ?></td>
    <td><?php echo $row['stock_date']; ?></td>
    <td>
        <a href="Stock.php?eid=<?php echo $row['stock_id'];?>&pid=<?php echo $pid;?>">Edit</a> |
        <a href="Stock.php?did=<?php echo $row['stock_id'];?>&pid=<?php echo $pid;?>"
           onclick="return confirm('Delete this stock entry?');">Delete</a>
    </td>
  </tr>
<?php } ?>
</table>

</body>
</html>

<?php include("Foot.php"); ?>
