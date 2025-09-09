<?php

session_start();

require_once "../database/connection.php";

$action = $_GET["action"];

switch ($action)
{
    case "create":
        createComment();
        break;
    case "reply":
        createReply();
        break;
}

function createComment() {
    global $conn;

    $description = $_POST["description"];
    $postId = $_POST["post_id"];
    $userId = $_SESSION["user_id"]; // Берем ID из сессии, а не из формы

    // Проверка данных
    if (empty($description) || empty($postId)) {
        die("Invalid data");
    }

    $sql = "INSERT INTO comments (description, user_id, post_id) VALUES (:desc, :user_id, :post_id)";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":desc" => $description,
        ":user_id" => $userId,
        ":post_id" => $postId
    ]);

    header("Location: /post.php?id={$postId}");
    exit;
}

function createReply()
{
    global $conn;

    $postId = $_POST["post_id"];
    $parentCommentId = $_POST["parent_comment_id"];
    $description = $_POST["description"];
    $userId = $_SESSION["user_id"];

    $sql = "INSERT INTO comments (description, post_id, parent_comment_id, user_id) VALUES (:a, :b, :c, :d);";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":a" => $description,
        ":b" => $postId,
        ":c" => $parentCommentId,
        ":d" => $userId
    ]);

    header("Location: /post.php?id={$postId}");
    exit;
}