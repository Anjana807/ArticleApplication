<?php
session_start();
if(!isset($_SESSION['role']) || ($_SESSION['role']!='admin'))
{
    header("location:login.php");
    exit();
}

?>

<!DOCTYPE html>
<html>
    
    <body>
        <h2>Welcome Admin</h2>
        <form method="POST" action="manage_roles.php">
            <input type="submit" value="Manage Roles">
        </form>
        <form method="POST" action="articles.php">
            <input type="submit" value="Manage Articles">
        </form>
        <form method="POST" action="viewreactions.php">
            <input type="submit" value="View Reactions">
        </form>
       
        <br>
        <br>
        <form method="POST" action="logout.php">
            <input type="submit" value="Log out">
        </form>
        
    </body>

</html>
