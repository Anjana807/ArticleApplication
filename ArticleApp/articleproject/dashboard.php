<?php
session_start();
include 'db.php';
 
if (!isset($_SESSION['role'])) {
    header("location: login.php");
    exit();
}
 
$role = $_SESSION['role'];
 
$sql = "select * from articles where visible='all' or visible=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $role);
$stmt->execute();
$result = $stmt->get_result();
 
 
function getReactionCount($conn, $articleid, $reactionType) {
    $stmt = $conn->prepare("select count(*) as total from article_votes where articleid = ? and reactions = ?");
    $stmt->bind_param("is", $articleid, $reactionType);
    $stmt->execute();
    $res = $stmt->get_result();
    return $res->fetch_assoc()['total'];
}  
?>
 
<!DOCTYPE html>
<html>
 
<body>
    <h2>Welcome <?=$_SESSION['role']?></h2>
 
    <?php while ($row = $result->fetch_assoc()): ?>
        <?php
            $articleid = $row['id'];
            $likecount = getReactionCount($conn, $articleid, 'like');
            $dislikecount = getReactionCount($conn, $articleid, 'dislike');
 
            $commentstmt = $conn->prepare("select u.username, av.comments from article_votes av join users u on av.userid = u.id where av.comments is not null and av.articleid = ?");
            $commentstmt->bind_param("i", $articleid);
            $commentstmt->execute();
            $commentResult = $commentstmt->get_result();
 
        ?>
        <div id="article-<?=$articleid ?>">
            <h2><?=$row['title']?></h2>
            <p><?= $row['content']?></p>
 
            <button type="button" onclick="vote(<?= $articleid ?>, 'like')">Like</button>
            <span id="likes-<?= $articleid ?>">like: <?= $likecount ?></span>
 
            <button type="button" onclick="vote(<?= $articleid ?>, 'dislike')">Dislike</button>
            <span id="dislikes-<?= $articleid ?>">dislike: <?= $dislikecount ?></span>
 
            <br><br>
 
            <form method="POST" onsubmit="submitCmttForm(event)" class="comments-form" id="comments-form-<?=$articleid?>">
                <input type="hidden" id='hidden-input-article' name="articleid" value="<?= $articleid ?>">
                Write Comments here:
                <textarea id="comments-<?= $articleid ?>" name="comments" required></textarea>
                <br>
                <input type="submit" value="Submit">
            </form>
 
 
            <p id="comments-response-<?= $articleid ?>"></p>
            <?php if($role == 'subscriber'): ?>
    <div class="subscriber-comments">
        <h4>Comments:</h4>
       
        <div class="subs-comments" id="subs-comments-<?=$articleid?>">
            <?php if ($commentResult->num_rows > 0): ?>
                <ul>
                    <?php while ($comment = $commentResult->fetch_assoc()): ?>
                        <li><?= $comment['username']?>:<?= $comment['comments']?></li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <p>No comments yet.</p>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
       
            <hr>
        </div>
        <?php endwhile; ?>
   
 
    <form method="POST" action="logout.php">
        <input type="submit" value="Log out">
    </form>
 
    <script>
        function vote(articleid, reaction) {
            const xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function () {
                if (this.readyState === 4 && this.status === 200) {
                    const data = JSON.parse(this.responseText);
                    document.getElementById("likes-" + articleid).textContent = "like: " + data.likes;
                    document.getElementById("dislikes-" + articleid).textContent = "dislike: " + data.dislikes;
                }
            };
            xhttp.open("POST", "votes.php", true);
            xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
            xhttp.send("articleid=" + articleid + "&reactions=" + reaction);
        }
 
function submitCmttForm(event) {
 
    event.preventDefault();
    const articleId = document.getElementById('hidden-input-article').value;
    const form = document.getElementById('comments-form-'+articleId);
    const formData = new FormData(form);
    form.reset();
    const xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
            if (this.readyState == 4 && this.status === 200) {
                document.getElementById("subs-comments-" + articleId).innerHTML = xhttp.responseText;
            }
        };
 
        xhttp.open("POST", "comments.php", true);
        xhttp.send(formData);
}

    </script>
</body>
</html>
 