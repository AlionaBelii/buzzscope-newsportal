<?php
session_start();

require_once "./components/header.php";
require_once "./helpers/app.php";

if(!isset($_SESSION["user_id"]))
{
    header("Location: /login.php");
    exit;
}

$userId = $_SESSION["user_id"];

$user = getUser($userId);

if ($user["is_admin"] === 0)
{
    header("Location: /index.php");
    exit;
}

$categories = getAll("categories");
$posts = getPostsWithCategories();
$postsCount = getTableCount("post_id", "posts");

?>

<script>
document.addEventListener('DOMContentLoaded', function() {
const toggleButtons = document.querySelectorAll('.toggle-btn');
    
    toggleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const content = this.previousElementSibling;
            const isExpanded = content.style.maxHeight !== '60px';
            
            if (isExpanded) {
                content.style.maxHeight = '60px';
                this.textContent = 'Read more';
            } else {
                content.style.maxHeight = content.scrollHeight + 'px';
                this.textContent = 'Show less';
            }
        });
    });
});
</script>

<body class="container">
    <div class="container-start-left">
        <div class="category-cntr">
            <h1 style="margin-bottom: 25px;">Create post:</h1>
            <form action="routes/posts.php?action=create" method="POST">
                <input class="input-main-category" type="text" name="title" placeholder="Title" required>
                <textarea class="input-main-category" style="width: 100%; min-height: 150px;" name="description" placeholder="Description" required></textarea>
                <select class="input-main-category" name="category_id" required>
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= $category["category_id"]?>">Id: <?= $category["category_id"] ?>; Name: <?= $category["name_eng"]?></option>
                    <?php } ?>
                </select>
                <input class="input-main-category" type="text" name="img" placeholder="Image's name in the folder (ex.: art-creation.png)">
                <input class="input-main-category" type="hidden" name="user_id">
                <input class="input-main-category" type="hidden" name="created_at">
                <input class="input-main-category" type="hidden" name="updated_at">
                <button class="white-btn" type="submit">Create</button>
            </form>
            <?php if (isset($_GET['success']) && $_GET['success'] === 'post_created'): ?>
                <div style="color: white; margin-top: 15px;" class="alert alert-success">Post created successfully!</div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger" style="color: white; margin-top: 15px;">
                    <?php echo match($_GET['error']) {
                        'create_failed' => 'Failed to create post',
                        default => 'An error occurred'
                    }; ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="category-white-cntr">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1 style="margin-bottom: 25px;">All Posts</h1>   
                <p><?= $postsCount ?></p>
            </div>
            <?php foreach ($posts as $post) { ?>
                <li style="display: flex; flex-direction: column; align-items: left; justify-content:center; color: black; display: flex; gap: 15px; flex-wrap: wrap; border-bottom: 1px solid #D6D6D6; padding: 15px 0px 15px 0px">
                    <div style="display: flex; gap: 5px; flex-wrap: wrap; justify-content: space-between;">
                        <div style="width: 100%; display: flex; align-items: center; justify-content: space-between; margin-bottom: 25px;">
                            <span style="color: #abababff; font-size: 12px;"><?= $post["created_at"] ?></span>
                            <a style="color: #ED1C24; font-weight: 600; padding: 5px 10px; border: 1px solid #D6D6D6;" href=""><?= $post["category_name"] ?></a>
                        </div>
                        <h2 style="margin-bottom: 15px;"><?= $post["title"] ?></h2>
                        <div style="width: 100%;">
                            <img style="width: 100%; height: 250px; overflow: hidden; object-fit: cover; object-position: center;" src="./public/images/posts/<?= $post["img"] ?>" alt="<?= $post["title"]?>">
                        </div>
                        <div class="post-content" style="max-height: 60px; overflow: hidden; transition: max-height 0.3s ease;">
                            <p style=""><?=  $post["description"] ?></p>
                        </div>
                        
                        <button class="toggle-btn white-small-btn" style="margin-top: 10px; cursor: pointer; align-self: flex-start;">Read more</button>
                        <form action="routes/posts.php?action=delete" method="POST">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="post_id" value="<?= $post['post_id'] ?>">
                            <button class="main-btn" type="submit">Delete</button>
                        </form>
                    </div>
                </li>
            <?php } ?>
        </div>
    </div>
</body>