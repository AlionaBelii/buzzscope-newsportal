<?php
require_once __DIR__ . "/../database/connection.php";



if (php_sapi_name() !== 'cli' && basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    $action = $_REQUEST['action'] ?? null; // Работает с GET и POST
    
    switch ($action) {
        case "create":
            createCategory();
            break;
        case "delete":
            $categoryId = $_REQUEST['category_id'] ?? null; // Работает с GET и POST
            if($categoryId) {
                deleteCategory($categoryId);
            }
            break;
    }
}


function createCategory()
{
    global $conn;
    
    $nameEng = $_POST["name_eng"];
    $nameRO = $_POST["name_ro"];
    $nameRu = $_POST["name_ru"];

    $sql = "INSERT INTO categories (name_eng, name_ro, name_ru) VALUES (:a, :b, :c);";

    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ":a" => $nameEng,
        ":b" => $nameRO,
        ":c" => $nameRu
    ]);

    header("Location: /dashboard-categories.php");
    exit;
}

function deleteCategory($categoryId)
{
    global $conn;

    $sql = "DELETE FROM categories WHERE category_id = :categoryId;";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        ":categoryId" => $categoryId
    ]);

    header("Location: /dashboard-categories.php");
    exit;

}
?>