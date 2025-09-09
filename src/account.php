<?php
session_start();
require_once "./components/header.php";
require_once "./helpers/app.php";

if(!isset($_SESSION["user_id"]))
{
    header("Location: /login.php");
    exit;
}
$user = getUser($_SESSION["user_id"]);
$userId = $_SESSION["user_id"];
$commentsCount = getTableCountDetailed("comment_id", "comments", "WHERE user_id = :user_id", [':user_id' => $userId]);

?>

<body class="container">
    <div class="container-start">
        <div class="account-cntr">
            <div style="display: flex; justify-content: space-between;">
                <div style="display: flex; flex-direction: column;">
                    <h1 style="margin-bottom: 35px;">Account</h1>    
                    <p style="margin-bottom: 25px;">Login: <strong style="color: #ED1C24"><?= $user["login"]?></strong></p>
                    <p style="margin-bottom: 25px;">Email: <strong style="color: black"><?= $user["email"]?></strong></p>
                    <p style="margin-bottom: 25px;">Count of comments: <strong style="color: black"><?= $commentsCount ?></strong></p>
                    <p>Is admin: <strong><?= $user['is_admin'] ? "Yes" : "No" ?></strong></p>
                </div>
                <div style="display: flex; align-items: flex-start; gap: 15px;">
                    <?php if ($user["is_admin"] == 1) { ?>
                        <a style="background-color: white; color: black; display: flex; font-weight: 600; align-items: center; font-size: 14px; justify-content: center;" href="/dashboard-posts.php" title="Create post">
                            <div style='display: flex; align-items: center; justify-content: center; border: 1px solid #ebebebff; padding: 5px;'>
                            <img style="height: 35px;" src="/public/write.svg" alt="">
                        </div>
                        </a>
                        <a style="background-color: white; color: black; display: flex; font-weight: 600; align-items: center; font-size: 14px; justify-content: center;" href="/dashboard-categories.php" title="Settings">
                        
                        <div style='display: flex; align-items: center; justify-content: center; border: 1px solid #ebebebff; padding: 5px;'>
                            <img style="height: 35px;" src="/public/settings.svg" alt="">
                        </div>
                        </a>
                    <?php } ?>
                    <form action="routes/auth.php?action=logout" method="POST">
                        <button class="main-btn" type="submit">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>