<?php
function e($v): string { return htmlspecialchars((string)($v ?? ""), ENT_QUOTES, "UTF-8"); }
$count = array_sum(array_map(fn($x) => (int)$x["quantity"], $_SESSION["cart"] ?? []));
$flash = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);
?>
<!doctype html><html lang="vi"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Shop Online</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f3f6fb;color:#26364b}.navbar{background:#172b4d}.brand{font-weight:800;letter-spacing:1px}
.hero{background:linear-gradient(120deg,#172b4d,#2874b9);color:white;border-radius:16px;padding:32px}
.card{border:0;border-radius:14px;box-shadow:0 5px 18px #1c355410}.product-icon{height:140px;background:#eaf1fb;border-radius:12px;display:grid;place-items:center;font-size:54px}
.price{color:#1769aa;font-weight:800}.page-title{font-weight:800;color:#172b4d}
</style></head><body>
<nav class="navbar navbar-dark"><div class="container">
<a class="navbar-brand brand" href="index.php">SHOP ONLINE</a>
<div class="d-flex gap-2"><a class="btn btn-outline-light" href="index.php">Cửa hàng</a>
<a class="btn btn-warning" href="index.php?action=cart">Giỏ hàng (<?= $count ?>)</a></div>
</div></nav><main class="container py-4">
<?php if ($flash): ?><div class="alert alert-info alert-dismissible fade show"><?= e($flash) ?><button class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
