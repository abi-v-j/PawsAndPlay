<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

//-------------- INSERT / UPDATE --------------
if(isset($_POST['btn_Submit']))
{
    $Category=$_POST['txt_category'];
    $hid=$_POST['hid_id'];

    //duplicate check
    $checkqry="select * from tbl_category where category_name='".$Category."'";
    if($hid)$checkqry.=" and category_id!='".$hid."'";

    $checkres=$conn->query($checkqry);
    if($checkres->num_rows>0)
    {
        ?>
        <script>alert("Category Already Exists");</script>
        <?php
    }
    else
    {
        if($hid)   //update
            $qry="update tbl_category set category_name='".$Category."' where category_id='".$hid."'";
        else       //insert
            $qry="insert into tbl_category(category_name) values('".$Category."')";

        if($conn->query($qry))
        {
            ?>
            <script>
                alert("Saved");
                window.location="Category.php";
            </script>
            <?php
        }
    }
}

//-------------- DELETE --------------
if(isset($_GET["did"]))
{ 
   $delqry="delete from tbl_category where category_id=".$_GET["did"];
   if($conn->query($delqry))
   {
       ?>
       <script>
         alert("Deleted");
         window.location="Category.php";
       </script>
       <?php
   }
}

//-------------- EDIT FILL --------------
$editName="";
$editId="";
if(isset($_GET["eid"]))
{
    $selEdit="select * from tbl_category where category_id=".$_GET["eid"];
    $resEdit=$conn->query($selEdit);
    if($row=$resEdit->fetch_assoc())
    {
        $editName=$row["category_name"];
        $editId   =$row["category_id"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Manage Category</title>

<!-- ========== PREMIUM DESIGN ========== -->
<style>
/* Unique namespace for Category page */
.cp-wrapper{
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --muted     : #6c757d;
    --radius    : 14px;
    --shadow    : 0 10px 35px rgba(0,0,0,.08);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}

.cp-wrapper *{box-sizing:border-box;font-family:var(--font);}
.cp-wrapper{
    background:#f5f7fb;
    min-height:100vh;
    padding:50px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* Card container */
.cp-card{
    background:#fff;
    width:100%;
    max-width:900px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:40px;
}

/* Title */
.cp-title{
    font-size:26px;
    font-weight:600;
    color:#111;
    text-align:center;
    margin-bottom:30px;
}

/* Form */
.cp-form{
    display:flex;
    flex-direction:column;
    gap:20px;
    margin-bottom:40px;
}

.cp-input-group{
    display:flex;
    align-items:center;
    gap:15px;
}

.cp-input-group label{
    flex:0 0 150px;
    font-weight:500;
    color:#333;
}

.cp-input-group input[type="text"]{
    flex:1;
    padding:10px 14px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    transition:.25s;
}

.cp-input-group input[type="text"]:focus{
    border-color:var(--primary);
    box-shadow:0 0 6px rgba(13,110,253,0.3);
    outline:none;
}

.cp-submit{
    display:flex;
    justify-content:center;
}
.cp-submit input[type="submit"]{
    background:var(--primary);
    color:#fff;
    padding:10px 28px;
    border:none;
    border-radius:8px;
    font-weight:500;
    cursor:pointer;
    transition:.25s;
}
.cp-submit input[type="submit"]:hover{
    background:var(--primary-h);
}

/* Table styling */
.cp-table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

.cp-table th, .cp-table td{
    padding:12px 14px;
    text-align:center;
    border-bottom:1px solid #f0f0f0;
}

.cp-table th{
    background:var(--primary);
    color:#fff;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.3px;
}

.cp-table tr:nth-child(even){
    background:#f9fbff;
}

.cp-table a{
    color:var(--primary);
    text-decoration:none;
    font-weight:500;
    transition:.2s;
}
.cp-table a:hover{
    text-decoration:underline;
}

/* Responsive */
@media (max-width:768px){
    .cp-card{padding:25px;}
    .cp-input-group{flex-direction:column;align-items:flex-start;}
    .cp-input-group label{flex:none;}
}
</style>
</head>

<body>
<div class="cp-wrapper">
  <div class="cp-card">
    <div class="cp-title">Manage Categories</div>

    <form id="form1" name="form1" method="post" action="" class="cp-form">
      <div class="cp-input-group">
        <label for="txt_category">Category Name</label>
        <input required type="text" name="txt_category" id="txt_category"
               value="<?php echo $editName; ?>"
               title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"
               pattern="^[A-Z]+[a-zA-Z ]*$"/>
        <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
      </div>

      <div class="cp-submit">
        <input type="submit" name="btn_Submit" id="btn_Submit"
               value="<?php echo $editId?'Update':'Submit'; ?>"/>
      </div>
    </form>

    <table class="cp-table">
      <tr>
        <th>SL No</th>
        <th>Category</th>
        <th>Action</th>
      </tr>
      <?php
        $selqry="select * from tbl_category";
        $result=$conn->query($selqry);
        $i=0;
        while($data=$result->fetch_assoc())
        {
            $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data["category_name"]; ?></td>
        <td>
            <a href="Category.php?eid=<?php echo $data["category_id"];?>">Edit</a> |
            <a href="Category.php?did=<?php echo $data["category_id"];?>"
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
