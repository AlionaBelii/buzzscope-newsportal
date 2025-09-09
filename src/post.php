<?php
session_start();
require_once "./helpers/app.php";
require_once "./database/connection.php";

$userId = $_SESSION["user_id"] ?? null;

$isLoggedIn = isset($userId);

$postId = $_GET['id'] ?? null;

$post = getPostById($postId);

$posts = getPostsWithCategoriesByID($postId);


if (!$postId) 
{
    header("Location: /index.php");
    exit;
}

if (!$post)
{
    die("Post not found: 404");
}

$commentsSQL = "SELECT * FROM comments INNER JOIN users ON comments.user_id = users.user_id WHERE post_id = :post_id AND parent_comment_id IS NULL";
$comments = getAllBySQL($commentsSQL, [':post_id' => $postId]);

require_once "./components/header.php";
?>

<body class="container">
    <div class="container-left">
                <div>
                    <div style="width: 100%; display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
                            <span style="color: #abababff; font-size: 12px;"><?= $post["created_at"] ?></span>
                            <a style="color: #ED1C24; font-weight: 600; padding: 5px 10px; border: 1px solid #D6D6D6;" href=""><?= $posts["category_name"] ?></a>
                    </div>
                    <h2 style="margin-bottom: 15px;"><?= $post["title"] ?></h2>
                    <div style="width: 100%;">
                        <img style="width: 100%; height: 500px; overflow: hidden; object-fit: cover; object-position: center;" src="./public/images/posts/<?= $post["img"] ?>" alt="<?= $posts["title"]?>">
                    </div>
                </div>
                <div style="">
                    <p style=""><?=  $posts["description"] ?></p>
                </div>
    </div>
    <div class="container-left">
        <h2 style="margin-bottom: 25px; padding: 25px 0px; border-bottom: 1px solid #D6D6D6;">Comments:</h2>
        <?php
    if ($isLoggedIn) {
        echo "<form action='routes/comments.php?action=create' method='POST'>
            <input type='hidden' name='post_id' value='{$post['post_id']}'> <!-- Только post_id -->
            <textarea class='input-main' name='description' rows='3' cols='50' placeholder='Leave your comment here...'></textarea>
            <button class='main-btn' type='submit'>Leave comment</button>
        </form>";
    }
    else
    {
        echo "<p style='display: flex; flex-direction: column; gap: 15px;'><u>Login in order to reply</u></p><a class='main-btn' style='justify-self: flex-start;' href='login.php'>Login</a>";
                
    }
    ?>
    <?php
        if (count($comments) > 0)
        {
            foreach ($comments as $comment)
            {
                echo "<div style='display: flex; flex-direction: column; gap: 20px; border: 1px solid #D6D6D6; padding: 25px;'>
                <span style='font-size: 12px; color: gray; font-weight:'>Comment ID: {$comment['comment_id']} </span>        
                <p style='margin-bottom: 25px;'>{$comment['description']}</p>
                    <a style='color: #ED1C24' href='user.php?id={$comment['user_id']}'>@{$comment['login']}</a>
                </div>";

                echo "<h3 style='margin-bottom: 25px;'>Replies:</h3>";

                
                $repliesSQL = "SELECT * FROM comments INNER JOIN users ON users.user_id = comments.user_id WHERE parent_comment_id = {$comment['comment_id']};";

                $replies = getAllBySQL($repliesSQL);

                foreach ($replies as $reply)
                {
                    echo "<div style='display: flex; flex-direction: column; gap: 20px; margin-left: 50px; border: 1px solid #D6D6D6; padding: 25px; padding-left: 25px;'>
                    <span style='font-size: 12px; color: gray; font-weight:'>Comment ID: {$reply['comment_id']} </span>    
                    <span style='font-size: 12px; color: gray; font-weight:'>Reply to comment ID: {$reply['parent_comment_id']} </span>    
                    <p style='margin-bottom: 25px;'>{$reply['description']}</p>
                        <a style='color: #ED1C24' href='user.php?id={$reply['user_id']}'>@{$reply['login']}</a>
                    </div>";
                }

                if ($isLoggedIn)
                {
                    echo "<form style='margin-left: 50px;' action='routes/comments.php?action=reply' method='POST'>
                        <input type='hidden' name='post_id' value='{$post['post_id']}'>
                        <input type='hidden' name='parent_comment_id' value='{$comment['comment_id']}'>
                        <textarea class='input-main' rows='3' cols='50' name='description' placeholder='Leave your reply...' required></textarea>
                        <button class='main-btn' type='submit'>Leave your reply...</button>
                    </form>";
                }
                else
                {
                    echo "<p style='display: flex; flex-direction: column; gap: 15px;'><u>Login in order to reply</u></p><a class='main-btn' style='justify-self: flex-start;' href='login.php'>Login</a>";
                }
            }
        }
        else
        {
            echo "<p>No comments yet.</p>";
        }
    ?>
    </div>
</body>