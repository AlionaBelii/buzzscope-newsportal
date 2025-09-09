<?php
session_start();
require_once "./components/header.php";
require_once "./helpers/app.php";
require_once "./database/connection.php";
require_once "./routes/categories.php";

$categories = getAll("categories");
$posts = getPostsWithCategories();
?>

<html>
    <body class="container">
        <div class="container-start">
            <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                <button id="btn-active" class="category-main-btn">All</button>
                <?php foreach ($categories as $category) { ?>
                    <button class="category-main-btn"><?= $category["name_eng"] ?></button>
                <?php } ?>
            </div>
        </div>
        <div class="container-main-left">
            <div class="post-cart">
                <?php foreach ($posts as $post) { ?>
                    <li style="display: flex; flex-direction: column; align-items: left; justify-content:center; color: black; display: flex; flex-wrap: wrap; border-bottom: 1px solid #D6D6D6; 
                    padding: 35px 0px 35px 0px">
                    <a style="color: black" href="post.php?id=<?= $post["post_id"] ?>">
                        <div style="display: flex; gap: 5px; flex-wrap: wrap; justify-content: space-between;">
                            <div style="width: 100%; display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
                                <span style="color: #abababff; font-size: 12px;"><?= $post["created_at"] ?></span>
                                <p style="color: #ED1C24; font-weight: 600; padding: 5px 10px; border: 1px solid #D6D6D6;" href=""><?= $post["category_name"] ?></p>
                            </div>
                            <h2 style="margin-bottom: 15px;"><?= $post["title"] ?></h2>
                            <div style="display: grid; grid-template-columns: 60% 35%; gap: 35px">
                                <div style="width: 100%;">
                                    <img class="post-link" style="width: 100%; height: 350px; overflow: hidden; object-fit: cover; object-position: center;" src="./public/images/posts/<?= $post["img"] ?>" alt="<?= $post["title"]?>">
                                </div>
                                <div style="display: flex; flex-direction: column; max-height: 350px; overflow: hidden; transition: max-height 0.3s ease; position: relative;">
                                    <p style="display: -webkit-box;
                                    -webkit-line-clamp: 10; /* Число строк */
                                    -webkit-box-orient: vertical;
                                    overflow: hidden;
                                    text-overflow: ellipsis;
                                    margin: 0;">
                                        <?=  $post["description"] ?>
                                    </p>
                                    <div style="position: absolute; bottom: 0; left: 0;display: flex; flex-direction: column; right: 0; height: 20px; background: linear-gradient(to bottom, transparent, white); pointer-events: none;">
                                    </div>
                                    <button class="main-btn" style="margin-top: 10px; cursor: pointer; align-self: flex-end; justify-self: flex-end; margin: 25px 0px;">Read more</button>
                                </div>
                        </div>
                       
                    
                    </div>
                    </a>
                    </li>
                <?php } ?>
            </div>
            <div  class="cntr-prognoza" style="align-self: flex-start; padding: 25px;background-color: white; border: 1px solid #D6D6D6;">
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <img style="height: 100px;" src="../public/sun.png" alt="Sun">

                    <h2>Very hot: <br> <span style="font-size: 14px;font-weight: 300; margin-top: 20px">stay home, be safe</span></h2>

                    <p style="font-size: 46px; font-weight: 600;">+39°C</p>
                </div>
            </div>
        </div>
    </body>
</html>