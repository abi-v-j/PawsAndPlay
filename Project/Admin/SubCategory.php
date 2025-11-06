<?php
include("../Assets/Connection/Connection.php");
include("Head.php");

/* -------- INSERT / UPDATE -------- */
if(isset($_POST['btn_submit']))
{
    $subName = trim($_POST['txt_subcategory']);
    $catId   = $_POST['sel_category'];
    $hid     = $_POST['hid_id'];          // 0 = new

    /* ---- duplication check ---- */
    $dup = "SELECT subcategory_id FROM tbl_subcategory 
            WHERE subcategory_name='".$subName."' AND category_id='".$catId."'";
    if($hid) $dup .= " AND subcategory_id !='".$hid."'";
    if($conn->query($dup)->num_rows){
        echo "<script>alert('Sub-Category already exists');</script>";
    }
    else{
        if($hid)      // update
            $qry = "UPDATE tbl_subcategory 
                    SET subcategory_name='".$subName."', category_id='".$catId."' 
                    WHERE subcategory_id='".$hid."'";
        else          // insert
            $qry = "INSERT INTO tbl_subcategory(subcategory_name, category_id) 
                    VALUES('".$subName."','".$catId."')";

        if($conn->query($qry)){
            echo "<script>alert('Saved');window.location='SubCategory.php';</script>";
        }
    }
}

/* -------- DELETE -------- */
if(isset($_GET['did'])){
    $del = "DELETE FROM tbl_subcategory WHERE subcategory_id='".$_GET['did']."'";
    if($conn->query($del)){
        echo "<script>alert('Deleted');window.location='SubCategory.php';</script>";
    }
}

/* -------- EDIT FILL -------- */
$editName = $editCat = $editId = "";
if(isset($_GET['eid'])){
    $sel = "SELECT * FROM tbl_subcategory WHERE subcategory_id='".$_GET['eid']."'";
    $res = $conn->query($sel);
    if($row=$res->fetch_assoc()){
        $editName = $row['subcategory_name'];
        $editCat  = $row['category_id'];
        $editId   = $row['subcategory_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sub-Category Manager</title>

<!-- ====== Custom Premium CSS ====== -->
<style>
.scp-wrapper{
  --primary:#0d6efd;
  --primary-h:#0b5ed7;
  --muted:#6c757d;
  --radius:14px;
  --shadow:0 10px 35px rgba(0,0,0,.08);
  --font:"Inter",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
}

.scp-wrapper *{box-sizing:border-box;font-family:var(--font);}
.scp-wrapper{
  background:#f5f7fb;
  min-height:100vh;
  padding:50px 20px;
  display:flex;
  justify-content:center;
  align-items:flex-start;
}

.scp-card{
  background:#fff;
  width:100%;
  max-width:950px;
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  padding:40px;
}

/* Title */
.scp-title{
  font-size:26px;
  font-weight:600;
  color:#111;
  text-align:center;
  margin-bottom:30px;
}

/* Form layout */
.scp-form{
  display:flex;
  flex-direction:column;
  gap:22px;
  margin-bottom:40px;
}

.scp-row{
  display:flex;
  align-items:center;
  gap:15px;
}

.scp-row label{
  flex:0 0 160px;
  font-weight:500;
  color:#333;
}

.scp-row select,
.scp-row input[type="text"]{
  flex:1;
  padding:10px 14px;
  border:1px solid #ccc;
  border-radius:8px;
  font-size:15px;
  transition:.25s;
}

.scp-row select:focus,
.scp-row input[type="text"]:focus{
  border-color:var(--primary);
  box-shadow:0 0 6px rgba(13,110,253,0.3);
  outline:none;
}

.scp-actions{
  display:flex;
  justify-content:center;
  gap:15px;
}

.scp-actions input[type="submit"],
.scp-actions input[type="reset"]{
  background:var(--primary);
  color:#fff;
  padding:10px 25px;
  border:none;
  border-radius:8px;
  font-weight:500;
  cursor:pointer;
  transition:.25s;
}

.scp-actions input[type="reset"]{
  background:#e9ecef;
  color:#212529;
}

.scp-actions input[type="submit"]:hover{background:var(--primary-h);}
.scp-actions input[type="reset"]:hover{background:#dee2e6;}

/* Table */
.scp-table{
  width:100%;
  border-collapse:collapse;
}

.scp-table th, .scp-table td{
  padding:12px 14px;
  text-align:center;
  border-bottom:1px solid #f0f0f0;
}

.scp-table th{
  background:var(--primary);
  color:#fff;
  text-transform:uppercase;
  letter-spacing:.3px;
}

.scp-table tr:nth-child(even){background:#f9fbff;}

.scp-table a{
  color:var(--primary);
  text-decoration:none;
  font-weight:500;
}

.scp-table a:hover{text-decoration:underline;}

/* Responsive */
@media(max-width:700px){
  .scp-row{flex-direction:column;align-items:flex-start;}
  .scp-row label{flex:none;margin-bottom:5px;}
}
</style>
</head>

<body>
<div class="scp-wrapper">
  <div class="scp-card">
    <div class="scp-title">Manage Sub-Categories</div>

    <form method="post" class="scp-form">
      <div class="scp-row">
        <label for="sel_category">Category *</label>
        <select required name="sel_category" id="sel_category">
          <option value="">-- select --</option>
          <?php
          $cat = "SELECT * FROM tbl_category ORDER BY category_name";
          $resCat = $conn->query($cat);
          while($r = $resCat->fetch_assoc()){
              $selected = ($r['category_id']==$editCat)?"selected":"";
              echo '<option '.$selected.' value="'.$r['category_id'].'">'.$r['category_name'].'</option>';
          }
          ?>
        </select>
      </div>

      <div class="scp-row">
        <label for="txt_subcategory">Sub-Category *</label>
        <input required type="text" name="txt_subcategory" id="txt_subcategory"
               value="<?php echo $editName; ?>"
               title="Name Allows Only Alphabets, Spaces and First Letter Must Be Capital Letter"
               pattern="^[A-Z][a-zA-Z ]*$"/>
        <input type="hidden" name="hid_id" value="<?php echo $editId; ?>"/>
      </div>

      <div class="scp-actions">
        <input type="submit" name="btn_submit"
               value="<?php echo $editId?'Update':'Submit'; ?>"/>
        <input type="reset" value="Cancel"/>
      </div>
    </form>

    <h3 style="margin-bottom:15px;color:#111;">Existing Sub-Categories</h3>
    <table class="scp-table">
      <tr>
        <th>SL No</th>
        <th>Category</th>
        <th>Sub-Category</th>
        <th>Action</th>
      </tr>
      <?php
      $sel = "SELECT s.*, c.category_name 
              FROM tbl_subcategory s
              INNER JOIN tbl_category c ON s.category_id = c.category_id
              ORDER BY c.category_name, s.subcategory_name";
      $res = $conn->query($sel);
      $i=0;
      while($row=$res->fetch_assoc()){
          $i++;
      ?>
      <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $row['category_name']; ?></td>
        <td><?php echo $row['subcategory_name']; ?></td>
        <td>
          <a href="SubCategory.php?eid=<?php echo $row['subcategory_id'];?>">Edit</a> |
          <a href="SubCategory.php?did=<?php echo $row['subcategory_id'];?>"
             onclick="return confirm('Delete this sub-category?');">Delete</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>
</div>

</body>
</html>
<?php include("Foot.php"); ?>
