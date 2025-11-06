 <option value="">....select....</option>
 <?php
include("../Connection/Connection.php");
?>
   
  <?php
	  $selqry="select * from tbl_subcategory where category_id=".$_GET["cid"];
	  $resOpt=$conn->query($selqry);
	  while($dataOpt=$resOpt->fetch_assoc())
	  {
		  ?>
          <option value="<?php echo $dataOpt["subcategory_id"]?>">
          <?php echo $dataOpt["subcategory_name"]?>
          </option>
          <?php
	  }
	  ?>

