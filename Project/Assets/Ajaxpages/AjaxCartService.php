<?php
session_start();
include("../Connection/Connection.php");
?>
<?php

    if ($_GET["action"]=="Delete") {
        $id = $_GET["id"];
        $delQry = "delete from tbl_bookservicebody where bookservicebody_id='" .$id. "'";
        $conn->query($delQry);
    }
    
?>
