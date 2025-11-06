<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

//-------------- INSERT / UPDATE --------------
if(isset($_POST['btn_submit']))
{
    $district=$_POST['sel_district'];
    $place=$_POST['txt_place'];
    $hid=$_POST['hid_id'];

    //duplicate check
    $checkqry="select * from tbl_place where place_name='".$place."' and district_id='".$district."'";
    if($hid)$checkqry.=" and place_id!='".$hid."'";

    $checkres=$conn->query($checkqry);
    if($checkres->num_rows>0)
    {
        ?>
        <script>alert("Place Already Exists");</script>
        <?php
    }
    else
    {
        if($hid)   //update
            $qry="update tbl_place set place_name='".$place."', district_id='".$district."' where place_id='".$hid."'";
        else       //insert
            $qry="insert into tbl_place(place_name,district_id) values('".$place."','".$district."')";

        if($conn->query($qry))
        {
            ?>
            <script>
                alert("Saved");
                window.location="Place.php";
            </script>
            <?php
        }
    }
}

//-------------- DELETE --------------
if(isset($_GET["did"]))
{
    $delqury="delete from tbl_place where place_id='".$_GET["did"]."'";
    if($conn->query($delqury))
    {
        ?>
        <script>
            alert("Deleted");
            window.location="Place.php";
        </script>
        <?php
    }
}

//-------------- EDIT FILL --------------
$editPlace="";
$editDistrict="";
$editId="";
if(isset($_GET["eid"]))
{
    $selEdit="select * from tbl_place where place_id=".$_GET["eid"];
    $resEdit=$conn->query($selEdit);
    if($row=$resEdit->fetch_assoc())
    {
        $editPlace=$row["place_name"];
        $editDistrict=$row["district_id"];
        $editId=$row["place_id"];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8"/>
<title>Manage Place</title>

<!-- ========== PREMIUM CUSTOM STYLES ========== -->
<style>
/* Unique namespace */
.pp-wrapper{
    --primary   : #0d6efd;
    --primary-h : #0b5ed7;
    --muted     : #6c757d;
    --radius    : 14px;
    --shadow    : 0 10px 30px rgba(0,0,0,.08);
    --font      : "Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}
.pp-wrapper *{box-sizing:border-box;font-family:var(--font);}
.pp-wrapper{
    background:#f5f7fb;
    min-height:100vh;
    padding:50px 20px;
    display:flex;
    flex-direction:column;
    align-items:center;
}

/* Card container */
.pp-card{
    background:#fff;
    width:100%;
    max-width:900px;
    border-radius:var(--radius);
    box-shadow:var(--shadow);
    padding:40px;
}

/* Header */
.pp-title{
    font-size:26px;
    font-weight:600;
    color:#111;
    text-align:center;
    margin-bottom:30px;
}

/* Form styling */
.pp-form{
    display:flex;
    flex-direction:column;
    gap:20px;
    margin-bottom:40px;
}

.pp-input-group{
    display:flex;
    align-items:center;
    gap:15px;
}

.pp-input-group label{
    flex:0 0 150px;
    font-weight:500;
    color:#333;
}

.pp-input-group input[type="text"],
.pp-input-group select{
    flex:1;
    padding:10px 14px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    transition:.25s;
}

.pp-input-group input:focus,
.pp-input-group select:focus{
    border-color:var(--primary);
    box-shadow:0 0 6px rgba(13,110,253,0.3);
    outline:none;
}

.pp-submit{
    display:flex;
    justify-content:center;
}
.pp-submit input[type="submit"]{
    background:var(--primary);
    color:#fff;
    padding:10px 28px;
    border:none;
    border-radius:8px;
    font-weight:500;
    cursor:pointer;
    transition:.25s;
}
.pp-submit input[type="submit"]:hover{
    background:var(--primary-h);
}

/* Table styling */
.pp-table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
}

.pp-table th, .pp-table td{
    padding:12px 14px;
    text-align:center;
    border-bottom:1px solid #f0f0f0;
}

.pp-table th{
    background:var(--primary);
    color:#fff;
    font-weight:600;
    text-transform:uppercase;
    letter-spacing:.3px;
}

.pp-table tr:nth-child(even){
    background:#f9fbff;
}

.pp-table a{
    color:var(--primary);
    text-decoration:none;
    font-weight:500;
    transition:.2s;
}
.pp-table a:hover{
    text-decoration:underline;
}

/* Responsive */
@media (max-width:600px){
    .pp-input-group{
        flex-direction:column;
        align-items:flex-start;
    }
    .pp-input-group label{
        flex:none;
    }
}
</style>
</head>

<body>
<div class="pp-wrapper">
  <div class="pp-card">
    <div class="pp-title">Manage Places</div>

    <form action="Place.php" method="post" class="pp-form">
      <div class="pp-input-group">
        <label for="sel_district">District</label>
        <select required name="sel_district" id="sel_district">
            <option value="">Select</option>
            <?php
            $selqry="select * from tbl_district";
            $resOpt=$conn->query($selqry);
            while($dataOpt=$resOpt->fetch_assoc())
            {
                $selected=($dataOpt["district_id"]==$editDistrict)?"selected":"";
                ?>
                <option value="<?php echo $dataOpt["district_id"];?>" <?php echo $selected;?>>
                    <?php echo $dataOpt["district_name"];?>
                </option>
                <?php
            }
            ?>
        </select>
      </div>

      <div class="pp-input-group">
        <label for="txt_place">Place</label>
        <input required type="text" name="txt_place" id="txt_place"
               value="<?php echo $editPlace; ?>"
               title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
               pattern="^[A-Z]+[a-zA-Z ]*$"/>
        <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
      </div>

      <div class="pp-submit">
        <input type="submit" name="btn_submit" id="btn_submit"
               value="<?php echo $editId?'Update':'Submit'; ?>"/>
      </div>
    </form>

    <table class="pp-table">
      <tr>
        <th>SL No</th>
        <th>District</th>
        <th>Place</th>
        <th>Action</th>
      </tr>
      <?php
        $selqry="select * from tbl_place p inner join tbl_district d on p.district_id=d.district_id";
        $result=$conn->query($selqry);
        $i=0;
        while($data=$result->fetch_assoc())
        {
            $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $data["district_name"]; ?></td>
        <td><?php echo $data["place_name"]; ?></td>
        <td>
            <a href="Place.php?eid=<?php echo $data['place_id'];?>">Edit</a> |
            <a href="Place.php?did=<?php echo $data['place_id'];?>"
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
