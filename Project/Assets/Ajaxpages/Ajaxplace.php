 <option value="">....select....</option>
 <?php
include("../Connection/Connection.php");
?>
   
  <?php
	  $selqry="select * from tbl_place where district_id=".$_GET["did"];
	  $resOpt=$conn->query($selqry);
	  while($dataOpt=$resOpt->fetch_assoc())
	  {
		  ?>
          <option value="<?php echo $dataOpt["place_id"]?>">
          <?php echo $dataOpt["place_name"]?>
          </option>
          <?php
	  }
	  ?>

