<?php

session_start();
include 'db.php';

if ($_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}


$sql="select id,username,email,role from users where role='viewer' or role='subscriber'";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)<=0)
{
    echo "<script> document.write('No user details found');</script>";
}

?>

<!DOCTYPE html>
<html>

<body>
    <?php if (mysqli_num_rows($result)>0):?>

    <h2>Admin Panel - Manage Roles</h2>    
    
    <table border="1" cellpadding="5" >
        <tr>
            <th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Change Role</th><th>Manage</th>
        </tr>
        
        <?php while ($row=mysqli_fetch_assoc($result)): ?>
        <tr class="table-row" id="table-row-<?php echo $row['id'] ?>">
            <td><?php echo $row['id']?></td>
            <td><?php echo $row['username'] ?></td>
            <td><?php echo $row['email'] ?></td>
            <td class="role-cell" id="role-cell-<?php echo $row['id'] ?>">
    <?php echo $row['role']; ?>
            </td>

            <td>
                <form method="POST" class="role-form" onsubmit="changerole(event)">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="hidden" name="action" value="update">
                    <select name="role" required>
                        <option value="" selected disabled>Select</option>
                        <option value="viewer">Viewer</option>
                        <option value="subscriber">Subscriber</option>
                        
                    </select>
                    <input type="submit" name="submit" value="Update">
                </form>
            </td>
            <td>
                <form method="POST" class="delete-form" onsubmit="deleteuser(event)" onsubmit="return confirm('Are you sure you want to delete this user?');">
               <input type="hidden" name="id" value="<?php echo $row['id'];?>">
                <input type="hidden" name="action" value="delete">
                <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php endif; ?>

    </table>
    <div id="deleteresult"></div> 
    <br>
    <form method="POST" action="admin.php">
            <input type="submit" value="Back">
        </form><br>
    <form action="logout.php" method="POST">
        <input type="submit" value="Logout">
    </form>
    <script>
    
    function changerole(event) 
    {
    event.preventDefault();
    const form = event.target;
    const userId = form.querySelector('input[name="id"]').value;
    const roleCell = document.getElementById('role-cell-' + userId);

    const formData = new FormData(form);
    const xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            roleCell.innerHTML = this.responseText;
        }
    };

    xhttp.open("POST", "roles.php", true);
    xhttp.send(formData);
}

function deleteuser(event)
{
    event.preventDefault();
    const deleteform=event.target;
    const userId = deleteform.querySelector('input[name="id"]').value;
    const deletedata = new FormData(deleteform);
    const xmlhttp = new XMLHttpRequest();
    const row = document.getElementById('table-row-'+userId);
    xmlhttp.onreadystatechange=function()
    {
        if(this.readyState==4 && this.status==200)
        {
            document.getElementById("deleteresult").innerHTML=this.responseText;
            if(row)
                {
                row.remove();
                }
        }
    }
    xmlhttp.open("POST","delete.php",true);
    xmlhttp.send(deletedata);

    
}

</script>
</body>
</html>

