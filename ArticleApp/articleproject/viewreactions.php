
<?php
session_start();
include 'db.php';

if($_SESSION['role']!="admin")
{
    header("location:login.php");
    exit();
}

$sql="select * from articles";
$stmt=$conn->prepare($sql);
$stmt->execute();
$result=$stmt->get_result();

?>

<html>
<body>
    <h1>View Reactions</h1>
    <table border="1">
        <tr><th>Title</th><th>Likes</th><th>Liked By</th><th>Dislikes</th><th>Disliked By</th><th>Comments</th><th>Commented by</th></tr>
        <?php while($row=$result->fetch_assoc()):?>
            <?php 
    $articleid = $row['id'];

    $likestmt = $conn->prepare("select count(*) as total from article_votes where articleid = ? and reactions = 'like'");
    $likestmt->bind_param("i", $articleid);
    $likestmt->execute();
    $likecount = $likestmt->get_result()->fetch_assoc()['total'];

    $dislikestmt = $conn->prepare("select count(*) as total from article_votes where articleid = ? and reactions = 'dislike'");
    $dislikestmt->bind_param("i", $articleid);
    $dislikestmt->execute();
    $dislikecount = $dislikestmt->get_result()->fetch_assoc()['total'];

    $userLikeStmt = $conn->prepare("select u.username from users u join article_votes av on u.id = av.userid where av.articleid = ? and av.reactions = 'like'");
    $userLikeStmt->bind_param("i", $articleid);
    $userLikeStmt->execute();
    $userLikesRes = $userLikeStmt->get_result();
    $likedUsers = [];
    while ($user = $userLikesRes->fetch_assoc()) {
        $likedUsers[] = $user['username'];
    }
    $userlist = !empty($likedUsers) ? implode(', ', $likedUsers) : 'No Likes';

    $userDislikeStmt = $conn->prepare("select u.username from users u join article_votes av on u.id = av.userid where av.articleid = ? and av.reactions = 'dislike'");
    $userDislikeStmt->bind_param("i", $articleid);
    $userDislikeStmt->execute();
    $userDislikeRes = $userDislikeStmt->get_result();
    $dislikedUsers = [];
    while ($user = $userDislikeRes->fetch_assoc()) {
        $dislikedUsers[] = $user['username'];
    }
    $dislist = !empty($dislikedUsers) ? implode(', ', $dislikedUsers) : 'No dislikes';

    $commentStmt = $conn->prepare("select u.username, av.comments from users u join article_votes av on u.id = av.userid where av.articleid = ? and av.comments is not null");
    $commentStmt->bind_param("i", $articleid);
    $commentStmt->execute();
    $commentRes = $commentStmt->get_result();

    $commentCollection = [];
    $userCommented = [];

    while ($rowComment = $commentRes->fetch_assoc()) {
        $commentCollection[] = $rowComment['comments'];
        $userCommented[] = $rowComment['username'];
    }

    $commentList = !empty($commentCollection) ? implode(', ', $commentCollection) : 'No comments';
    $userCommentList = !empty($userCommented) ? implode(', ', $userCommented) : 'No comments';
    ?>
        <tr>
            <td><?=$row['title']?></td>
            <td><?=$likecount?></td>
            <td><?=$userlist?></td>
            <td><?=$dislikecount?></td>
            <td><?=$dislist?></td>
            <td><?=$commentList?></td>
            <td><?=$userCommentList?></td>
        </tr>
        <?php endwhile; ?>

    </table>
    <br>
    <form method="POST" action="admin.php">
        <input type="submit" value="Back">
   </form>
    <form method="POST" action="logout.php">
        <input type="submit" value="Logout">
        </form>


</body>
</html>
