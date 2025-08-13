<?php
include 'db.php';
if($_SERVER["REQUEST_METHOD"]=="POST")
{
    $username=$_POST['username'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $role='Viewer';
    $sql="insert into users(username,email,password,role) values (?,?,?,?)";
    $stmt=$conn->prepare($sql);
    $stmt->bind_param("ssss",$username,$email,$password,$role);
    if($stmt->execute())
    {
        header("location:login.php");
    }
    else
    {
        echo "Email or Password already exists.";
    }
}


?>
<html>
   
    <body>
        <h2>Register</h2>
        <form method="POST">
            Username:<input type="text" name="username" required><br><br>
            Email:<input type="email" name="email" required><br><br>
            Password:<input type="password" name="password" required><br><br>
            <input type="submit" name="Register">
             
        </form>
        <br>Already have an account?<a href='login.php'>Log In</a>
    </body>
</html>