<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id'])) {
    echo "User not logged in";
    exit;
}

$userid = $_SESSION['id'];

if (isset($_POST['articleid']) && isset($_POST['reactions'])) {
    $articleid = $_POST['articleid'];
    $reactions = $_POST['reactions'];
    $check = $conn->prepare("select * from article_votes where userid=? and articleid=?");
    $check->bind_param("ii", $userid, $articleid);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {

        $update = $conn->prepare("update article_votes set reactions=? where userid=? and articleid=?");
        $update->bind_param("sii", $reactions, $userid, $articleid);
        $update->execute();
    } else {
        
        $insert = $conn->prepare("insert into article_votes(userid, articleid, reactions) values (?, ?, ?)");
        $insert->bind_param("iis", $userid, $articleid, $reactions);
        $insert->execute();
    }

    
    $likestmt=$conn->prepare("select count(*) as total from article_votes where articleid=? and reactions='like'");
    $likestmt->bind_param("i",$articleid);
    $likestmt->execute();
    $likeres=$likestmt->get_result();
    $likecount=$likeres->fetch_assoc()['total'];


    $dislikestmt=$conn->prepare("select count(*) as total from article_votes where articleid=? and reactions='dislike'");
    $dislikestmt->bind_param("i",$articleid);
    $dislikestmt->execute();
    $dislikeres=$dislikestmt->get_result();
    $dislikecount=$dislikeres->fetch_assoc()['total'];

    echo json_encode([
        'likes' => $likecount,
        'dislikes' => $dislikecount
    ]);
}
?>


