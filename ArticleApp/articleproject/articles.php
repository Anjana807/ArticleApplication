<?php
session_start();
include 'db.php';
if ($_SESSION['role']!="admin")
{
    header("location:login.php");
    exit();
}

$sql="select id,title,content,visible from articles";
$result=mysqli_query($conn,$sql);


?>
<html>
    
    <body>
        <h2> Manage Articles </h2>
        <form method="POST" id="create-article" onsubmit="createfunction(event)">
            <input type="hidden" name="action" value="create">
            Title:<input type="text" name="title" required><br>
            content:<textarea name="content" required></textarea><br>
            visible to:
            <select name="visibility" required>
                <option value="" selected disabled>Select</option>
                <option value="all">All</option>
                <option value="Viewer">Viewer</option>
                <option value="Subscriber">Subscriber</option>
            </select><br>
            <input type="submit" value="Create">
</form>
<p id="create-result"></p>

<h2> All Articles </h2>
<table border="1">
    <tr><th>Title</th><th>Content</th><th>Visible To</th><th>Delete</th></tr>
    <tbody id="table-body">
        <?php while($row=mysqli_fetch_assoc($result)): ?>
        <tr class="table-row-" id="table-row-<?=$row['id']?>">
        <td><?=$row['title'] ?></td>
        <td><?=$row['content']?></td>
        <td><?=$row['visible']?></td>
        <td>
            <form id="delete-form" onsubmit="deletearticle(event)">
                <input type="hidden" name="id" value="<?=$row['id']?>">
            <input type="submit" name="submit" value="Delete">
            </form>
        </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<p id="delete-result"></p>
<form method="POST" action="admin.php">
            <input type="submit" value="Back">
        </form>
    </body>

    <script>

       function createfunction(event)
       {
        event.preventDefault();
        const form = event.target;
        const xhttp = new XMLHttpRequest();
        const formdata = new FormData(form);
        xhttp.onreadystatechange = function()
        {
            if(this.readyState==4 && this.status==200)
            {
                document.getElementById("table-body").innerHTML = this.responseText;
                form.reset();
                
            }
        } 
        xhttp.open("POST","createarticle.php",true);
        xhttp.send(formdata);

       }

       

       function deletearticle(event)
       {
        event.preventDefault();
        const form = event.target;
        const xhttp = new XMLHttpRequest();
        const articleid = form.querySelector('input[name="id"]').value;
        const row = document.getElementById("table-row-"+articleid);
        const formdata = new FormData(form);
        xhttp.onreadystatechange = function()
        {
            if(this.readyState==4 && this.status==200)
            {
                if (this.responseText == "success") {
                if (row) row.remove();
                document.getElementById("delete-result").innerText = "Article deleted successfully.";
            } else {
                document.getElementById("delete-result").innerText = "Failed to delete the article.";
            }
                
            }
        }
        
        xhttp.open("POST","deletearticle.php",true);
        xhttp.send(formdata);
       
       }


    </script>

</html>
