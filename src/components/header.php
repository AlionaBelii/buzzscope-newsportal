<?php

require_once "./helpers/app.php";

$user = null;
if (isset($_SESSION["user_id"])) {
    $user = getUser($_SESSION["user_id"]);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>BuzzCope</title>
    <link rel="stylesheet" href="css/style.css" />
    <link rel="icon" href="/public/buzzscope-flaticon.svg">

</head>
<body>
   <header style='min-height: 130px;  margin: 15px 0px 15px 0px; background: white; display: flex; align-items: center; border-bottom: 1px solid #D6D6D6'>
        <div style='display: flex; flex-wrap: wrap; width: 100%; gap: 30px; justify-content: space-between; align-items: center;'>
            <div style='display: flex; gap: 25px; align-items: center;'>
                <a href=""><img src="../public/burger-menu.svg" alt="Burger menu"></a>
                <div style='display: flex; gap: 15px; border: 1px solid #D6D6D6; padding: 10px; align-items: center;'>
                    <input type="text" placeholder="Search">
                    <a href=""><img src="../public/loop.svg" alt="Loop"></a>
                </div>
            </div>
            <a style="height: 65px;" href="index.php"><img style='height: 65px;' src="/public/buzzscope-logo.png" alt="Logo of Buzzscope"></a>
            <div class="header-lang-cntr">
                <div style="display: flex; gap: 25px;">
                    <a href="" class="lang-button" id="lang-active">ENG</a>
                    <a href="" class="lang-button">RO</a>
                </div>
                <!-- <a href="login.php" class="main-btn">Login</a> -->
                <?php
                   if (isset($_SESSION["user_id"]) && $user) {
                        echo '<a href="login.php" class="main-btn">Hi, ' . htmlspecialchars($user["login"]) . '</a>';
                    } else {
                        echo '<a href="login.php" class="main-btn">Login</a>';
                    }
                ?>
            </div>
        </div>
    </header> 
</body>
</html>