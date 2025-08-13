<?php
session_start();
include 'db.php';
$userid = $_SESSION('id');
if(isset($_POST))
{
    echo "hi";
$articleid = $_POST['articleid'];
$comments = $_POST['comments'];

$sql="update article_votes set comments=? where articleid=? and userid=?";
$stmt=$conn->prepare($sql);
$stmt->bind_param("sii",$comments,$articleid,$userid);
$stmt->excute()
echo "Thank you for commenting";
}
else
{
    echo "error occured:".$conn->error;
}

?>