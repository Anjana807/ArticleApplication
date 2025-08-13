<?php
include 'db.php';
session_start();
if($_SERVER["REQUEST_METHOD"]=="POST")
{
 $email=$_POST['email'];
 $password=$_POST['password'];
 
 $sql="select * from users where email=?";
 $stmt=$conn->prepare($sql);
 $stmt->bind_param("s",$email);
 $stmt->execute();
 $result=$stmt->get_result();
 $user=$result->fetch_assoc();

 if($user && $password==$user['password'])
 {
    $_SESSION['id']=$user['id'];
    $_SESSION["username"]=$user["username"];
    $_SESSION["role"] = $user["role"];

    if($user['role']=='admin')
    {
        header("location:admin.php");
        exit();
    }
    else
    {
        header("location:dashboard.php");
        exit();
    }
 }
 else
 {
    echo "Invalid email or password";
 }
}


?>
<html>
    
    <body>
        <h2>Login</h2>
        <form method="POST">
            Email:<input type="email" name="email" required><br><br>
            Password:<input type="password" name="password" required><br><br>
            <input type="submit" value="Login">
        </form>
        <br>
        New User?<a href="register.php">Register Here</a>
</form>
    </body>
</html>