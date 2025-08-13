
<?php
session_start();
include 'db.php';

if(isset($_POST['role']) && isset($_POST['id'])){
    $newrole = $_POST['role'];
    $userid=(int)$_POST['id'];

    if(!empty($_POST['role']))
    {  
    
    $stmt = $conn->prepare("UPDATE users SET role=? WHERE id=?");
    $stmt->bind_param("si", $newrole, $userid);
    if($stmt->execute())
    {
      echo $newrole;
    }
    else
    {
        echo "error occured";
    }
    }
    else
    {
        echo "please select a role.";

    }


}


?>