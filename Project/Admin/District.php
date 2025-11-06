<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

//-------------- INSERT / UPDATE --------------
if(isset($_POST['btn_submit']))
{
    $DistrictName=$_POST['txt_district'];
    $hid=$_POST['hid_id'];

    //duplicate check
    $checkqry="select * from tbl_district where district_name='".$DistrictName."'";
    if($hid)$checkqry.=" and district_id!='".$hid."'";

    $checkres=$conn->query($checkqry);
    if($checkres->num_rows>0)
    {
        ?>
        <script>alert("District Already Exists");</script>
        <?php
    }
    else
    {
        if($hid)   //update
            $qry="update tbl_district set district_name='".$DistrictName."' where district_id='".$hid."'";
        else       //insert
            $qry="insert into tbl_district(district_name) values('".$DistrictName."')";

        if($conn->query($qry))
        {
            ?>
            <script>
                alert("Saved");
                window.location="District.php";
            </script>
            <?php
        }
    }
}

//-------------- DELETE --------------
if(isset($_GET['did']))
{
    $delqury="delete from tbl_district where district_id='".$_GET['did']."'";
    if($conn->query($delqury))
    {
        ?>
        <script>
            alert("Deleted");
            window.location="District.php";
        </script>
        <?php
    }
}

//-------------- EDIT FILL --------------
$editName="";
$editId="";
if(isset($_GET['aid']))
{
    $selEdit="select * from tbl_district where district_id=".$_GET['aid'];
    $resEdit=$conn->query($selEdit);
    if($row=$resEdit->fetch_assoc())
    {
        $editName=$row["district_name"];
        $editId   =$row["district_id"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Manage District</title>

<!-- ========== PREMIUM DESIGN ========== -->
<style>
/* Unique namespace */
.dp-wrapper{
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --muted     : #6c757d;
    --radius    : 14px;
    --shadow    : 0 10px 35px rgba(0,0,0,.08);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.dp-wrapper *{box-sizing:border-box;font-family:var(--font);}
.dp-wrapper{
    background:#f5f7fb;
    min-height:100vh;
    padding:50px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

.dp-card{
    background:#fff;
    width:100%;
    max-width:900px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:40px;
}

.dp-title{
    font-size:26px;
    font-weight:600;
    color:#111;
    text-align:center;
    margin-bottom:30px;
}

/* Form styling */
.dp-form{
    display:flex;
    flex-direction:column;
    gap:20px;
    margin-bottom:40px;
}

.dp-input-group{
    display:flex;
    align-items:center;
    gap:15px;
}

.dp-input-group label{
    flex:0 0 150px;
    font-weight:500;
    color:#333;
}

.dp-input-group input[type="text"]{
    flex:1;
    padding:10px 14px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    transition:.25s;
}

.dp-input-group input[type="text"]:focus{
    border-color:var(--primary);
    box-shadow:0 0 6px rgba(13,110,253,0.3);
    outline:none;
}

.dp-submit{
    display:flex;
    justify-content:center;
}
.dp-submit input[type="submit"]{
    background:var(--primary);
    color:#fff;
    padding:10px 28px;
    border:none;
    border-radius:8px;
    font-weight:500;
    cursor:pointer;
    transition:.25s;
}
.dp-submit input[type="submit"]:hover{
    background:var(--primary-h);
}

/* Table styling */
.dp-table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

.dp-table th, .dp-table td{
    padding:12px 14px;
    text-align:center;
    border-bottom:1px solid #f0f0f0;
}

.dp-table th{
    background:var(--primary);
    color:#fff;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.3px;
}

.dp-table tr:nth-child(even){
    background:#f9fbff;
}

.dp-table a{
    color:var(--primary);
    text-decoration:none;
    font-weight:500;
    transition:.2s;
}
.dp-table a:hover{
    text-decoration:underline;
}
</style>
</head>

<body>
<div class="dp-wrapper">
  <div class="dp-card">
    <div class="dp-title">Manage Districts</div>

    <form action="District.php" method="post" class="dp-form">
      <div class="dp-input-group">
        <label for="txt_district">District Name</label>
        <input required type="text" name="txt_district" id="txt_district"
               value="<?php echo $editName; ?>"
               title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"
               pattern="^[A-Z]+[a-zA-Z ]*$"/>
        <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
      </div>
      <div class="dp-submit">
        <input type="submit" name="btn_submit" id="btn_submit"
               value="<?php echo $editId?'Update':'Submit'; ?>"/>
      </div>
    </form>

    <table class="dp-table">
      <tr>
        <th>SL No</th>
        <th>District Name</th>
        <th>Action</th>
      </tr>
      <?php
        $selqry="select * from tbl_district";
        $result=$conn->query($selqry);
        $i=0;
        while($data=$result->fetch_assoc())
        {
            $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data["district_name"]; ?></td>
        <td>
          <a href="District.php?aid=<?php echo $data["district_id"];?>">Edit</a> |
          <a href="District.php?did=<?php echo $data["district_id"];?>"
             onclick="return confirm('Are you sure?')">Delete</a>
        </td>
      </tr>
      <?php
        }
      ?>
    </table>
  </div>
</div>
</body>
</html>
<?php include("Foot.php"); ?>
