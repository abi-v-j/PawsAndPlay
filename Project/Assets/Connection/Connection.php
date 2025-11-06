<?php
$server="localhost";
$user="root";
$password="";
$database="db_pawsandplay";

$conn=mysqli_connect($server,$user,$password,$database);

if(!$conn)
{
	echo "connection failed";
}
