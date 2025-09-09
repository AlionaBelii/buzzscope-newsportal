<?php
session_start();

require_once __DIR__ .  "/../helpers/app.php";
require_once __DIR__ . "/../database/connection.php";

// if (!isset($_SESSION['user_id'])) {
//     header("Location: /login.php");
//     exit;
// }

if (!isAdmin($_SESSION["user_id"]))
{
    header("Location: /index.php");
    exit;
}

$action = $_REQUEST['action'] ?? null;

switch ($action)
{
    case "create":
        createPost();
        break;
    case "delete":
        $postId = $_REQUEST['post_id'] ?? null;
        if($postId)
        {
            deletePost($postId);
        }
        break;
}

function createPost()
{
    global $conn;

    try {
        
        $title = $_POST["title"];
        $description = $_POST["description"];
        $img = $_POST["img"];
        $createdAt = date('Y-m-d H:i:s');
        $categoryId = $_POST["category_id"];
        $userId = $_SESSION["user_id"];
        
        if (empty($title) || empty($description) || empty($categoryId))
        {
            throw new Exception("Required fields are missing!");
        }
   
        $sql = "INSERT INTO posts (title, description, img, created_at, updated_at, category_id, user_id) VALUES (:title, :description, :img, :created_at, :updated_at, :category_id, :user_id)";

        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ":title" => $title,
            ":description" => $description,
            ":img" => $img,
            ":created_at" => $createdAt,
            ":updated_at" => $createdAt,
            ":category_id" => $categoryId,
            ":user_id" => $userId
        ]);

        header("Location: /dashboard-posts.php?success=post_created");
        exit;
    } catch (Exception $e)
    {
        error_log("Error creating post: " . $e->getMessage());
        header("Location: /dashboard-posts.php?error=create_failed");
        exit;
    }
}

function deletePost($postId)
{
    global $conn;

    $sql = "DELETE FROM posts WHERE post_id = :postId;";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":postId" => $postId
    ]);

    header("Location: /dashboard-posts.php");
    exit;
}
?>