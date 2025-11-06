<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

//-------------- INSERT / UPDATE --------------
if(isset($_POST['btn_submit']))
{
    $BrandName=$_POST['txt_name'];
    $hid=$_POST['hid_id'];

    //duplicate check (ignore current record on edit)
    $checkqry="select * from tbl_brand where brand_name='".$BrandName."'";
    if($hid)$checkqry.=" and brand_id!='".$hid."'";

    $checkres=$conn->query($checkqry);
    if($checkres->num_rows>0)
    {
        ?>
        <script>alert("Brand Already Exists");</script>
        <?php
    }
    else
    {
        if($hid)   //update
            $qry="update tbl_brand set brand_name='".$BrandName."' where brand_id='".$hid."'";
        else       //insert
            $qry="insert into tbl_brand(brand_name) values('".$BrandName."')";

        if($conn->query($qry))
        {
            ?>
            <script>
                alert("Saved");
                window.location="Brand.php";
            </script>
            <?php
        }
    }
}

//-------------- DELETE --------------
if(isset($_GET["did"]))
{
    $delqry="delete from tbl_brand where brand_id=".$_GET["did"];
    if($conn->query($delqry))
    {
        ?>
        <script>
            alert("Deleted");
            window.location="Brand.php";
        </script>
        <?php
    }
}

//-------------- EDIT FILL --------------
$editName="";
$editId="";
if(isset($_GET["eid"]))
{
    $selEdit="select * from tbl_brand where brand_id=".$_GET["eid"];
    $resEdit=$conn->query($selEdit);
    if($row=$resEdit->fetch_assoc())
    {
        $editName=$row["brand_name"];
        $editId   =$row["brand_id"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Manage Brand</title>

<!-- ========= PREMIUM STYLING ========= -->
<style>
/* Unique namespace */
.bp-wrapper{
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --muted     : #6c757d;
    --radius    : 14px;
    --shadow    : 0 10px 35px rgba(0,0,0,.08);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.bp-wrapper *{box-sizing:border-box;font-family:var(--font);}
.bp-wrapper{
    background:#f5f7fb;
    min-height:100vh;
    padding:50px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* Main container card */
.bp-card{
    background:#fff;
    width:100%;
    max-width:900px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:40px;
}

/* Heading */
.bp-title{
    font-size:26px;
    font-weight:600;
    color:#111;
    text-align:center;
    margin-bottom:30px;
}

/* Form styling */
.bp-form{
    display:flex;
    flex-direction:column;
    gap:20px;
    margin-bottom:40px;
}

.bp-input-group{
    display:flex;
    align-items:center;
    gap:15px;
}

.bp-input-group label{
    flex:0 0 150px;
    font-weight:500;
    color:#333;
}

.bp-input-group input[type="text"]{
    flex:1;
    padding:10px 14px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    transition:.25s;
}

.bp-input-group input[type="text"]:focus{
    border-color:var(--primary);
    box-shadow:0 0 6px rgba(13,110,253,0.3);
    outline:none;
}

.bp-submit{
    display:flex;
    justify-content:center;
}
.bp-submit input[type="submit"]{
    background:var(--primary);
    color:#fff;
    padding:10px 28px;
    border:none;
    border-radius:8px;
    font-weight:500;
    cursor:pointer;
    transition:.25s;
}
.bp-submit input[type="submit"]:hover{
    background:var(--primary-h);
}

/* Table styling */
.bp-table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

.bp-table th, .bp-table td{
    padding:12px 14px;
    text-align:center;
    border-bottom:1px solid #f0f0f0;
}

.bp-table th{
    background:var(--primary);
    color:#fff;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.3px;
}

.bp-table tr:nth-child(even){
    background:#f9fbff;
}

.bp-table a{
    color:var(--primary);
    text-decoration:none;
    font-weight:500;
    transition:.2s;
}
.bp-table a:hover{
    text-decoration:underline;
}
</style>

</head>
<body>
<div class="bp-wrapper">
  <div class="bp-card">
    <div class="bp-title">Manage Brands</div>

    <form id="form1" name="form1" method="post" action="" class="bp-form">
      <div class="bp-input-group">
        <label for="txt_name">Brand Name</label>
        <input required type="text" name="txt_name" id="txt_name"
               value="<?php echo $editName; ?>"
               title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"
               pattern="^[A-Z]+[a-zA-Z ]*$"/>
        <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
      </div>
      <div class="bp-submit">
        <input type="submit" name="btn_submit" id="btn_submit"
               value="<?php echo $editId?'Update':'Submit'; ?>"/>
      </div>
    </form>

    <table class="bp-table">
      <tr>
        <th>SL No</th>
        <th>Brand Name</th>
        <th>Action</th>
      </tr>
      <?php
        $selqry="select * from tbl_brand";
        $result=$conn->query($selqry);
        $i=0;
        while($data=$result->fetch_assoc())
        {
            $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data["brand_name"]; ?></td>
        <td>
          <a href="Brand.php?eid=<?php echo $data["brand_id"];?>">Edit</a> |
          <a href="Brand.php?did=<?php echo $data["brand_id"];?>"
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
