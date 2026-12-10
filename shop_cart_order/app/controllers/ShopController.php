<?php
class ShopController {
    private Product $products;
    private Order $orders;

    public function __construct(PDO $db) {
        $this->products = new Product($db);
        $this->orders = new Order($db);
    }

    public function index(): void {
        $products = $this->products->getAll();
        require __DIR__ . "/../views/shop/index.php";
    }

    public function add(): void {
        $id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
        $product = $id ? $this->products->find((int)$id) : null;
        if (!$product) {
            $_SESSION["flash"] = "Không tìm thấy sản phẩm.";
            header("Location: index.php"); exit;
        }
        $id = (int)$product["id"];
        if (isset($_SESSION["cart"][$id])) {
            $_SESSION["cart"][$id]["quantity"]++;
        } else {
            $_SESSION["cart"][$id] = [
                "id" => $id, "name" => $product["name"],
                "price" => (float)$product["price"], "quantity" => 1
            ];
        }
        $_SESSION["flash"] = "Đã thêm sản phẩm vào giỏ hàng.";
        header("Location: index.php?action=cart"); exit;
    }

    public function cart(): void {
        $cart = $_SESSION["cart"] ?? [];
        $total = 0;
        foreach ($cart as $item) $total += $item["price"] * $item["quantity"];
        require __DIR__ . "/../views/shop/cart.php";
    }

    public function remove(): void {
        $id = filter_input(INPUT_POST, "product_id", FILTER_VALIDATE_INT);
        if ($id) unset($_SESSION["cart"][$id]);
        $_SESSION["flash"] = "Đã xóa sản phẩm khỏi giỏ hàng.";
        header("Location: index.php?action=cart"); exit;
    }

    public function checkout(): void {
        $cart = $_SESSION["cart"] ?? [];
        if (!$cart) {
            $_SESSION["flash"] = "Giỏ hàng đang trống.";
            header("Location: index.php?action=cart"); exit;
        }
        $total = 0;
        foreach ($cart as $item) $total += $item["price"] * $item["quantity"];
        require __DIR__ . "/../views/shop/checkout.php";
    }

    public function placeOrder(): void {
        $cart = $_SESSION["cart"] ?? [];
        $name = trim($_POST["customer_name"] ?? "");
        if (!$cart || $name === "" || mb_strlen($name) > 150) {
            $_SESSION["flash"] = "Giỏ hàng trống hoặc tên khách hàng không hợp lệ.";
            header("Location: index.php?action=checkout"); exit;
        }
        $total = 0;
        foreach ($cart as $item) $total += $item["price"] * $item["quantity"];
        $orderId = $this->orders->create($name, $total);
        unset($_SESSION["cart"]);
        $_SESSION["success_order"] = [
            "id" => $orderId, "name" => $name, "total" => $total
        ];
        header("Location: index.php?action=success"); exit;
    }

    public function success(): void {
        $order = $_SESSION["success_order"] ?? null;
        unset($_SESSION["success_order"]);
        require __DIR__ . "/../views/shop/success.php";
    }
}
