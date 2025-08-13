<?php
session_start();
include 'db.php';

if(isset($_POST['id']))
{
    $id=$_POST['id'];
    $sql="delete from articles where id=?";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("i",$id);
    if($stmt->execute())
    {
        echo "success";

       

    }
    else
    {
        echo "Error occured while deleting the article";
    }

}
?>