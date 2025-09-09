<?php

require_once __DIR__ . '/../database/connection.php';

function getAll($tableName)
{
    global $conn;

    $sql = "SELECT * FROM $tableName";

    $stmt = $conn->prepare($sql);

    $stmt->execute();

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $result;
}

function getAllBySQL($sql, $params = []) {
    global $conn;
    
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("SQL Error: " . $e->getMessage());
        return [];
    }
}

function getById($sql)
{
    global $conn;

    $stmt = $conn->prepare($sql);

    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result;
}

function getUser($userId)
{
    global $conn;

    $userSql = "SELECT * FROM users WHERE user_id = :id";

    $userStmt = $conn->prepare($userSql);

    $userStmt->execute([
        ":id" => $userId
    ]);

    $user = $userStmt->fetch(PDO::FETCH_ASSOC);

    return $user;
}

function getTableCount($column, $tableName)
{
    global $conn;
    
    try {
    $sql = "SELECT count($column) AS total_number FROM $tableName;";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    return $result["total_number"];
    } catch(PDOException $e) {
        error_log("Database error in getTableCount(): " . $e->getMessage());
        return 0;
    }
}

function getTableCountDetailed($column, $table, $where = '', $params = []) {
    global $conn;
    
    try {
        // Собираем SQL-запрос
        $sql = "SELECT COUNT({$column}) AS count FROM {$table}";
        
        // Добавляем условие WHERE если оно передано
        if (!empty($where)) {
            $sql .= " " . $where;
        }
        
        // Подготавливаем и выполняем запрос
        $stmt = $conn->prepare($sql);
        $stmt->execute($params);
        
        // Получаем результат
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return (int)($result['count'] ?? 0);
        
    } catch (PDOException $e) {
        // Логируем ошибки
        error_log("Database error in getTableCount(): " . $e->getMessage());
        return 0;
    }
}
function isAdmin($userId)
{
    $user = getUser($userId);

    return $user && isset($user["is_admin"]) && $user["is_admin"] == 1;
}

function getPostsWithCategories()
{
    global $conn;
    $sql = "SELECT p.*, c.name_eng as category_name 
            FROM posts p
            JOIN categories c ON p.category_id = c.category_id
            ORDER BY p.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();

    return $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getPostsWithCategoriesByID($postId)
{
    global $conn;
    $sql = "SELECT p.*, c.name_eng as category_name 
            FROM posts p
            JOIN categories c ON p.category_id = c.category_id
            WHERE p.post_id = :post_id
            ORDER BY p.created_at DESC";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([":post_id" => $postId]);
    
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getPostById($postId)
{
    global $conn;

    $sql = "SELECT p.*, c.name_eng as category_name 
            FROM posts p
            JOIN categories c ON p.category_id = c.category_id
            WHERE p.post_id = :post_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":post_id" => $postId
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

?>