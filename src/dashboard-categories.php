<?php
session_start();

require_once "./components/header.php";
require_once "./helpers/app.php";
require_once "./database/connection.php";
require_once "./routes/categories.php";

if (!isset($_SESSION["user_id"]))
{
    header("Location: /login.php");
    exit;
}

$userId = $_SESSION["user_id"];

$user = getUser($userId);

if($user["is_admin"] === 0)
{
    header("Location: /index.php");
    exit;
}

$categories = getAll("categories");
$categoriesCount = getTableCount("category_id", "categories");

?>

<body class="container">
    <div class="container-start-left">
        <div class="category-cntr">
            <h1 style="margin-bottom: 25px;">Create category:</h1>
            <form action="routes/categories.php?action=create" method="POST">
            <input class="input-main-category" type="text" name="name_eng" placeholder="Name in English">       
            <input class="input-main-category" type="text" name="name_ro" placeholder="Name in Roumanian">       
            <input class="input-main-category" type="text" name="name_ru" placeholder="Name in Russian">
            <button class="white-btn" type="submit">Create</button>       
            </form>
        </div>
        <div class="category-white-cntr">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="margin-bottom: 25px;">All Categories</h1>
                <p><?= $categoriesCount ?></p>
            </div>
             <?php if (count($categories) !== 0) { ?>
                <?php foreach ($categories as $category) { ?>
                    <li style="display: flex; flex-direction: column; align-items: left; justify-content:center; color: black; display: flex; gap: 15px; flex-wrap: wrap; border-bottom: 1px solid #D6D6D6; padding: 15px 0px 15px 0px">
                    <div style="display: flex; gap: 5px; flex-wrap: wrap;">
                        <p style="padding: 5px; border: 1px solid #D6D6D6;">Category id: <strong><?= $category["category_id"] ?></strong></p>
                        <p style="padding: 5px; border: 1px solid #D6D6D6;">Name in ENG: <strong><?= $category["name_eng"] ?></strong></p>
                        <p style="padding: 5px; border: 1px solid #D6D6D6;">Name in RO: <strong><?= $category["name_ro"] ?></strong></p>
                        <p style="padding: 5px; border: 1px solid #D6D6D6;">Name in RU: <strong><?= $category["name_ru"] ?></strong></p>
                    </div>
                    <form action="routes/categories.php" method="POST">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="category_id" value="<?= $category['category_id'] ?>">
                        <button class="main-btn" type="submit">Delete</button>
                    </form>
                </li>
                <?php } ?>
            <?php } else { ?>
                <p style="color: black; padding: 5px; font-weight: 600;">No categories yet.</p>    
            <?php } ?>
        </div>
    </div>
</body>