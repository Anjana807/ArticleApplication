<?php
$conn=mysqli_connect("localhost","root","","articledb");
if(!$conn)
{
    die("Connection failed:".mysqli_connect_error());
}
?>