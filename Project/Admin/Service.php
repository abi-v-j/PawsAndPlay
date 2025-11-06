<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

/* -------- INSERT / UPDATE -------- */
if(isset($_POST['btn_submit']))
{
    $serviceName   = $_POST['txt_name'];
    $serviceDetails= $_POST['txt_details'];
    $servicePrice  = $_POST['txt_price'];
    $hid           = $_POST['hid_id'];

    /* ---- duplicate check ---- */
    $check = "SELECT * FROM tbl_service WHERE service_name='".$serviceName."'";
    if($hid) $check .= " AND service_id != '".$hid."'";
    if($conn->query($check)->num_rows){
        echo "<script>alert('Service already exists');</script>";
    }
    else
    {
        /* ---- photo handle ---- */
        $servicePhoto = $oldPhoto = $_POST['old_photo'] ?? '';
        if($_FILES['file_photo']['name']){
            $servicePhoto = $_FILES['file_photo']['name'];
            $tempPhoto    = $_FILES['file_photo']['tmp_name'];
            move_uploaded_file($tempPhoto,"../Assets/Files/servicephotos/".$servicePhoto);
        }

        if($hid)
            $qry = "UPDATE tbl_service SET service_name='".$serviceName."',
                                            service_details='".$serviceDetails."',
                                            service_price='".$servicePrice."',
                                            service_photo='".$servicePhoto."'
                    WHERE service_id='".$hid."'";
        else
            $qry = "INSERT INTO tbl_service(service_name,service_details,service_price,service_photo)
                    VALUES('".$serviceName."','".$serviceDetails."','".$servicePrice."','".$servicePhoto."')";

        if($conn->query($qry)){
            echo "<script>alert('Saved');window.location='Service.php';</script>";
        }
    }
}

/* -------- DELETE -------- */
if(isset($_GET['did'])){
    $del = "DELETE FROM tbl_service WHERE service_id='".$_GET['did']."'";
    if($conn->query($del)){
        echo "<script>alert('Deleted');window.location='Service.php';</script>";
    }
}

/* -------- EDIT FILL -------- */
$editName=$editDetails=$editPrice=$editPhoto=$editId="";
if(isset($_GET['eid'])){
    $sel = "SELECT * FROM tbl_service WHERE service_id='".$_GET['eid']."'";
    $res = $conn->query($sel);
    if($row=$res->fetch_assoc()){
        $editName    = $row['service_name'];
        $editDetails = $row['service_details'];
        $editPrice   = $row['service_price'];
        $editPhoto   = $row['service_photo'];
        $editId      = $row['service_id'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Service Manager</title>

<!-- ========== MODERN CUSTOM CSS ========== -->
<style>
.sp-wrapper{
    --primary:#0d6efd;
    --primary-h:#0b5ed7;
    --bg:#f5f7fb;
    --text:#111;
    --muted:#6c757d;
    --radius:16px;
    --shadow:0 12px 35px rgba(0,0,0,.08);
    --font:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.sp-wrapper *{box-sizing:border-box;font-family:var(--font);}
.sp-wrapper{
    min-height:100vh;
    background:var(--bg);
    padding:40px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* Card Container */
.sp-card{
    background:#fff;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    width:100%;
    max-width:1000px;
    padding:35px;
}

/* Title */
.sp-title{
    text-align:center;
    font-size:26px;
    font-weight:600;
    color:var(--text);
    margin-bottom:25px;
}

/* Form */
.sp-form{
    display:flex;
    flex-direction:column;
    gap:20px;
    margin-bottom:35px;
}

.sp-input-row{
    display:flex;
    align-items:center;
    gap:15px;
}
.sp-input-row label{
    flex:0 0 150px;
    font-weight:500;
    color:#333;
}
.sp-input-row input[type=text],
.sp-input-row input[type=number]{
    flex:1;
    padding:10px 14px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    transition:.25s;
}
.sp-input-row input:focus{
    border-color:var(--primary);
    box-shadow:0 0 6px rgba(13,110,253,0.3);
    outline:none;
}
.sp-input-row input[type=file]{
    flex:1;
    font-size:14px;
}

.sp-submit{
    display:flex;
    justify-content:center;
}
.sp-submit input{
    background:var(--primary);
    color:#fff;
    border:none;
    border-radius:8px;
    padding:10px 28px;
    font-weight:500;
    cursor:pointer;
    transition:.25s;
}
.sp-submit input:hover{background:var(--primary-h);}

/* Table */
.sp-table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    font-size:15px;
}
.sp-table th, .sp-table td{
    padding:12px 10px;
    text-align:center;
    border-bottom:1px solid #eee;
}
.sp-table th{
    background:var(--primary);
    color:#fff;
    font-weight:600;
    letter-spacing:.3px;
}
.sp-table tr:nth-child(even){
    background:#f9fbff;
}
.sp-table img{
    border-radius:8px;
    box-shadow:0 3px 6px rgba(0,0,0,0.1);
}
.sp-table a{
    color:var(--primary);
    text-decoration:none;
    font-weight:500;
    transition:.2s;
}
.sp-table a:hover{
    text-decoration:underline;
}

/* Responsive */
@media(max-width:768px){
    .sp-input-row{flex-direction:column;align-items:flex-start;}
    .sp-input-row label{flex:none;}
}
</style>

</head>
<body>

<div class="sp-wrapper">
  <div class="sp-card">
    <div class="sp-title">Service Manager</div>

    <form action="" method="post" enctype="multipart/form-data" class="sp-form">
        <div class="sp-input-row">
            <label for="txt_name">Name</label>
            <input required type="text" name="txt_name" id="txt_name"
                   value="<?php echo $editName; ?>"
                   title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"
                   pattern="^[A-Z]+[a-zA-Z ]*$"/>
        </div>

        <div class="sp-input-row">
            <label for="txt_details">Details</label>
            <input required type="text" name="txt_details" id="txt_details"
                   value="<?php echo $editDetails; ?>"/>
        </div>

        <div class="sp-input-row">
            <label for="txt_price">Price (₹)</label>
            <input required type="number" name="txt_price" id="txt_price"
                   value="<?php echo $editPrice; ?>" min="1"/>
        </div>

        <div class="sp-input-row">
            <label for="file_photo">Photo</label>
            <input type="file" name="file_photo" id="file_photo"/>
            <?php if($editPhoto){ ?>
                <img src="../Assets/Files/servicephotos/<?php echo $editPhoto; ?>" width="80"/>
                <input type="hidden" name="old_photo" value="<?php echo $editPhoto; ?>"/>
            <?php } ?>
        </div>

        <div class="sp-submit">
            <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
            <input type="submit" name="btn_submit" id="btn_submit"
                   value="<?php echo $editId?'Update':'Register'; ?>"/>
        </div>
    </form>

    <table class="sp-table">
      <tr>
        <th>SL No</th>
        <th>Service Name</th>
        <th>Details</th>
        <th>Price (₹)</th>
        <th>Photo</th>
        <th>Action</th>
      </tr>
      <?php
        $sel = "SELECT * FROM tbl_service ORDER BY service_name";
        $res = $conn->query($sel);
        $i=0;
        while($row=$res->fetch_assoc()){
            $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['service_name']; ?></td>
        <td><?php echo $row['service_details']; ?></td>
        <td><?php echo $row['service_price']; ?></td>
        <td><img src="../Assets/Files/servicephotos/<?php echo $row['service_photo']; ?>" width="100"/></td>
        <td>
            <a href="Service.php?eid=<?php echo $row['service_id'];?>">Edit</a> |
            <a href="Service.php?did=<?php echo $row['service_id'];?>"
               onclick="return confirm('Delete this service?');">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
