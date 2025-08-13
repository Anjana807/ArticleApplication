<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id'])) {
  die("User not logged in.");
}
$userid = $_SESSION['id'];
$articleid = $_POST['articleid'];
$comments = $_POST['comments'];

if (isset($_POST['articleid']) && isset( $_POST['comments'])) 
{

  $select = $conn->prepare("select * from article_votes where userid=? and articleid=?");
  $select->bind_param("ii", $userid, $articleid);
  $select->execute();
  $res = $select->get_result();

  if ($res->num_rows > 0) {
    $update = $conn->prepare("update article_votes set comments=? where userid=? and articleid=?");
    $update->bind_param("sii", $comments, $userid, $articleid);
    if($update->execute())
    {
        echo "Comment added sucessfully";
    }
    else
    {
        echo "Error occured";
    }
    
  } 
  else {
    $insert = $conn->prepare("insert into article_votes(userid,articleid,reactions,comments) values (?, ?, NULL, ?)");
    $insert->bind_param("iis", $userid, $articleid, $comments);
    if($success = $insert->execute())
    {
        echo "Comment added sucssfully!";
    }
    else
    {
        echo "Error occured";
    }
    
  }

  $display = $conn->prepare("select u.username, av.comments from article_votes av join users u on u.id = av.userid where av.comments is not null and av.articleid=?");
  $display->bind_param("i",$articleid);
  $display->execute();
  $displayResult = $display->get_result();

  if($displayResult->num_rows>0)
  {
  
   while($row=$displayResult->fetch_assoc())
   {
    echo "<li>";
    echo $row['username'].":".$row['comments'];
    echo "</li>";

   }
  
  }
  else
  {
    echo "No comments yet";
  }
}


?>
