<?php
include("../Connection/Connection.php");
session_start();
$selqry="select * from tbl_bookservicehead where user_id='".$_SESSION["uid"]."' and bookservicehead_status='0'";

$result=$conn->query($selqry);
if($result->num_rows>0)
{
	
	if($row=$result->fetch_assoc())
	{
		$bid = $row["bookservicehead_id"];
		
		
		
		$selqry="select * from tbl_bookservicebody where bookservicehead_id='".$bid."' and service_id='".$_GET["id"]."'";
		//echo $selqry;
		$result=$conn->query($selqry);
		if($result->num_rows>0)
		{
			 echo "Already Added to bookservicebody";
			
		}
		else
		{
		
		 $insQry1="insert into tbl_bookservicebody(service_id,bookservicehead_id)values('".$_GET["id"]."','".$bid."')";
         if($conn->query($insQry1))
          { 
             echo "Added to bookservicebody";
                        }
                        else
                        {
	                       echo"Failed";
                        }
		}
		
	}
	
}
else
{
	

$insQry=" insert into tbl_bookservicehead(user_id,bookservicehead_date)values('".$_SESSION["uid"]."',curdate())";
			if($conn->query($insQry))
			{
				$selqry1="select MAX(bookservicehead_id) as id from tbl_bookservicehead";
                $result=$conn->query($selqry1);
				if($row=$result->fetch_assoc())
				{
					$bid=$row["id"];
					
					
					$selqry="select * from tbl_bookservicebody where bookservicehead_id='".$bid."'and service_id='".$_GET["id"]."'";
		$result=$conn->query($selqry);
		if($result->num_rows>0)
		{
			 echo "Already Added to bookservicebody";
			
		}
		else
		{
					
					
	                   $insQry1="insert into tbl_bookservicebody(service_id,bookservicehead_id)values('".$_GET["id"]."','".$bid."')";
                        if($conn->query($insQry1))
                        { 
                          echo "Added to bookservicebody";
                        }
                        else
                        {
	                       echo"Failed";
                        }
					  
		}

                }
			}
}
?>