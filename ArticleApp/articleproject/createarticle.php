<?php
session_start();
include 'db.php';
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $visibility = $_POST['visibility'];
 
    $stmt = $conn->prepare("insert into articles(title, content, visible) values (?, ?, ?)");
    $stmt->bind_param("sss", $title, $content, $visibility);
 
    if ($stmt->execute()) {
        $sql = "SELECT id, title, content, visible FROM articles";
        $result = mysqli_query($conn, $sql);
 
        while ($row = mysqli_fetch_assoc($result)) {
            echo '<tr class="table-row-" id="table-row-' . $row['id'] . '">';
            echo "<td>".$row['title']."</td>";
            echo "<td>".$row['content']."</td>";
            echo "<td>".$row['visible']."</td>";
            echo '<td>
                    <form id="delete-form-' . $row['id'] . '" onsubmit="deletearticle(event)">
                        <input type="hidden" name="id" value="' . $row['id'] . '">
                        <input type="submit" name="submit" value="Delete">
                    </form>
                  </td>';
            echo '</tr>';
        }
    } else {
        echo "An error occurred";
    }
}
?>