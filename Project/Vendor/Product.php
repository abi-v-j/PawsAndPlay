<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

/* ----------- INSERT / UPDATE ------------ */
if (isset($_POST['btn_submit'])) {
  $productName = trim($_POST['txt_name']);
  $productDet = trim($_POST['txt_details']);
  $productPrice = trim($_POST['txt_price']);
  echo $subCatId = $_POST['sel_subcategory'];
  $hid = $_POST['hid_id'];          // 0 = new

  /* ---- duplication check ---- */
  $dup = "SELECT product_id FROM tbl_product 
            WHERE product_name='" . $productName . "' AND subcategory_id='" . $subCatId . "'";
  if ($hid)
    $dup .= " AND product_id !='" . $hid . "'";
  if ($conn->query($dup)->num_rows) {
    echo "<script>alert('Product name already exists in this sub-category');</script>";
  } else {
    /* ---- photo handle ---- */
    $productPhoto = $oldPhoto = $_POST['old_photo'] ?? '';
    if (isset($_FILES['file_photo']['name']) && $_FILES['file_photo']['error'] == 0) {
      $productPhoto = $_FILES['file_photo']['name'];
      move_uploaded_file(
        $_FILES['file_photo']['tmp_name'],
        "../Assets/Files/Productphotos/" . $productPhoto
      );
    }

    if ($hid)      // update
      $qry = "UPDATE tbl_product 
                    SET product_name='" . $productName . "',
                        product_details='" . $productDet . "',
                        product_photo='" . $productPhoto . "',
                        product_price='" . $productPrice . "',
                        subcategory_id='" . $subCatId . "'
                    WHERE product_id='" . $hid . "'";
    else          // insert
      $qry = "INSERT INTO tbl_product(product_name,product_details,product_photo,product_price,subcategory_id,vendor_id)
                    VALUES('" . $productName . "','" . $productDet . "','" . $productPhoto . "','" . $productPrice . "','" . $subCatId . "','" . $_SESSION['vid'] . "')";

    if ($conn->query($qry)) {
      //echo "<script>alert('Saved');window.location='Product.php';</script>";
    }
  }
}

/* ----------- DELETE ----------- */
if (isset($_GET['did'])) {
  $del = "DELETE FROM tbl_product WHERE product_id='" . $_GET['did'] . "'";
  if ($conn->query($del)) {
    echo "<script>alert('Deleted');window.location='Product.php';</script>";
  }
}

/* ----------- EDIT FILL ----------- */
$editName = $editDet = $editPrice = $editPhoto = $editSub = $editId = "";
if (isset($_GET['eid'])) {
  $sel = "SELECT p.*, s.category_id 
            FROM tbl_product p
            INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
            WHERE p.product_id='" . $_GET['eid'] . "'";
  $res = $conn->query($sel);
  if ($row = $res->fetch_assoc()) {
    $editName = $row['product_name'];
    $editDet = $row['product_details'];
    $editPrice = $row['product_price'];
    $editPhoto = $row['product_photo'];
    $editSub = $row['subcategory_id'];
    $editCat = $row['category_id'];
    $editId = $row['product_id'];
  }
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <title>Product Manager</title>
  <script src="../Assets/JQ/jQuery.js"></script>
  <script>
    function getSubcategory(cid) {
      $.ajax({
        url: "../Assets/AjaxPages/AjaxSubcategory.php?cid=" + cid,
        success: function (html) {
          $("#sel_subcategory").html(html);
        }
      });
    }
  </script>

  <!-- ✅ Custom CSS with unique class name -->
  <style>
    .product-manager-style {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f9fbfd;
      color: #333;
      padding: 30px;
      max-width: 1000px;
      margin: 40px auto;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-manager-style h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #2c3e50;
      letter-spacing: 0.5px;
    }

    .product-manager-style table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
      background-color: #fff;
      border-radius: 8px;
      overflow: hidden;
    }

    .product-manager-style th,
    .product-manager-style td {
      padding: 12px 15px;
      border-bottom: 1px solid #e0e0e0;
      text-align: left;
    }

    .product-manager-style th {
      background-color: #3498db;
      color: white;
      font-weight: 600;
    }

    .product-manager-style tr:hover {
      background-color: #f2f9ff;
      transition: 0.2s;
    }

    .product-manager-style input[type="text"],
    .product-manager-style input[type="number"],
    .product-manager-style select,
    .product-manager-style input[type="file"] {
      width: 95%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 6px;
      outline: none;
      transition: 0.2s;
    }

    .product-manager-style input[type="text"]:focus,
    .product-manager-style input[type="number"]:focus,
    .product-manager-style select:focus {
      border-color: #3498db;
      box-shadow: 0 0 4px #3498db66;
    }

    .product-manager-style input[type="submit"] {
      background: #3498db;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: 0.3s;
    }

    .product-manager-style input[type="submit"]:hover {
      background: #2980b9;
    }

    .product-manager-style a {
      color: #3498db;
      text-decoration: none;
      margin: 0 5px;
      font-weight: 500;
    }

    .product-manager-style a:hover {
      color: #1f6fa5;
      text-decoration: underline;
    }

    .product-manager-style img {
      border-radius: 6px;
      border: 1px solid #ddd;
    }
  </style>
</head>

<body>
  <div class="product-manager-style">
    <h2>Product Management</h2>

    <form id="form1" name="form1" method="post" action="" enctype="multipart/form-data">
      <table>
        <tr>
          <td>Category *</td>
          <td>
            <select required name="sel_category" id="sel_category" onchange="getSubcategory(this.value)">
              <option value="">-- select --</option>
              <?php
              $cat = "SELECT * FROM tbl_category ORDER BY category_name";
              $resCat = $conn->query($cat);
              while ($r = $resCat->fetch_assoc()) {
                $selected = ($r['category_id'] == $editCat) ? "selected" : "";
                echo '<option ' . $selected . ' value="' . $r['category_id'] . '">' . $r['category_name'] . '</option>';
              }
              ?>
            </select>
          </td>
        </tr>
        <tr>
          <td>Sub-Category *</td>
          <td>
            <select required name="sel_subcategory" id="sel_subcategory">
              <option value="">-- select --</option>
              <?php
              if ($editSub) {   // pre-fill on edit
                $sub = "SELECT * FROM tbl_subcategory WHERE category_id='" . $editCat . "' ORDER BY subcategory_name";
                $resSub = $conn->query($sub);
                while ($s = $resSub->fetch_assoc()) {
                  $selected = ($s['subcategory_id'] == $editSub) ? "selected" : "";
                  echo '<option ' . $selected . ' value="' . $s['subcategory_id'] . '">' . $s['subcategory_name'] . '</option>';
                }
              }
              ?>
            </select>
          </td>
        </tr>
        <tr>
          <td>Name</td>
          <td>
            <input required type="text" name="txt_name" id="txt_name2" value="<?php echo $editName; ?>"
              title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
              pattern="^[A-Z][a-zA-Z ]*$" />
          </td>
        </tr>
        <tr>
          <td>Details</td>
          <td><input required type="text" name="txt_details" id="txt_details" value="<?php echo $editDet; ?>" /></td>
        </tr>
        <tr>
          <td>Photo</td>
          <td>
            <input type="file" name="file_photo" id="file_photo" />
            <?php if ($editPhoto) { ?>
              <img src="../Assets/Files/Productphotos/<?php echo $editPhoto; ?>" width="80" />
              <input type="hidden" name="old_photo" value="<?php echo $editPhoto; ?>" />
            <?php } ?>
          </td>
        </tr>
        <tr>
          <td>Price (₹)</td>
          <td><input required type="number" name="txt_price" id="txt_price" value="<?php echo $editPrice; ?>" min="1" />
          </td>
        </tr>
        <tr>
          <td colspan="2" align="center">
            <input type="hidden" name="hid_id" value="<?php echo $editId; ?>" />
            <input type="submit" name="btn_submit" id="btn_submit" value="<?php echo $editId ? 'Update' : 'Submit'; ?>" />
          </td>
        </tr>
      </table>
    </form>

    <br />
    <table>
      <tr>
        <th>SLNO</th>
        <th>Category</th>
        <th>Sub-Category</th>
        <th>Product Name</th>
        <th>Details</th>
        <th>Photo</th>
        <th>Price</th>
        <th>Action</th>
      </tr>
      <?php
      $sel = "SELECT p.*, s.subcategory_name, c.category_name
          FROM tbl_product p
          INNER JOIN tbl_subcategory s ON p.subcategory_id = s.subcategory_id
          INNER JOIN tbl_category c ON s.category_id = c.category_id
          ORDER BY c.category_name, s.subcategory_name, p.product_name";
      $res = $conn->query($sel);
      $i = 0;
      while ($row = $res->fetch_assoc()) {
        $i++;
        ?>
        <tr>
          <td><?php echo $i; ?></td>
          <td><?php echo $row['category_name']; ?></td>
          <td><?php echo $row['subcategory_name']; ?></td>
          <td><?php echo $row['product_name']; ?></td>
          <td><?php echo $row['product_details']; ?></td>
          <td><img src="../Assets/Files/Productphotos/<?php echo $row['product_photo']; ?>" width="100" /></td>
          <td><?php echo $row['product_price']; ?></td>
          <td>
            <a href="Product.php?eid=<?php echo $row['product_id']; ?>">Edit</a> |
            <a href="Product.php?did=<?php echo $row['product_id']; ?>"
              onclick="return confirm('Delete this product?');">Delete</a> |
            <a href="Gallery.php?pid=<?php echo $row['product_id']; ?>">Gallery</a> |
            <a href="Stock.php?pid=<?php echo $row['product_id']; ?>">Stock</a>
          </td>
        </tr>
      <?php } ?>
    </table>
  </div>

</body>

</html>

<?php include("Foot.php"); ?>
