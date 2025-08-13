<?php
session_start();
include 'db.php';

if ($_SESSION['role'] != "admin") {
    exit("Unauthorized access");
}

$sql = "SELECT id,title,content,visible FROM articles";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $id = $row['id'];
    echo "<tr>";
    echo "<td>{$row['title']}</td>";
    echo "<td>{$row['content']}</td>";
    echo "<td>{$row['visible']}</td>";
    echo "<td>
            <form onsubmit='deletearticle(event)'>
                <input type='hidden' name='id' value='{$id}'>
                <input type='submit' value='Delete'>
            </form>
          </td>";
    echo "</tr>";
}
?>
