<?php
session_start();
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../app/models/Product.php";
require_once __DIR__ . "/../app/models/Order.php";
require_once __DIR__ . "/../app/controllers/ShopController.php";
try {
    $db = (new Database())->connect();
    $app = new ShopController($db);
    switch ($_GET["action"] ?? "index") {
        case "add": $app->add(); break;
        case "cart": $app->cart(); break;
        case "remove": $app->remove(); break;
        case "checkout": $app->checkout(); break;
        case "place-order": $app->placeOrder(); break;
        case "success": $app->success(); break;
        default: $app->index(); break;
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo "<h3>Lỗi kết nối hoặc truy vấn database</h3>";
    echo "<p>Kiểm tra database shop_db và chạy database/database.sql.</p>";
    // echo htmlspecialchars($e->getMessage());
}
