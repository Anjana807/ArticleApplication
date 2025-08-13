<?php
session_start();
include 'db.php';
if(isset($_POST['id']))
{
    $id = $_POST['id'];
    $stmt = $conn->prepare("delete from users where id=?");
    $stmt->bind_param("i",$id);
    if($stmt->execute())
    {
        echo "User Deleted successfully";
    }
    else
    {
        echo "error occured";
    }
}

?>