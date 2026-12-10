<?php require __DIR__ . "/../layout/header.php"; ?>
<div class="card text-center p-5"><div class="display-3">✅</div>
<?php if ($order): ?><h2 class="text-success fw-bold">Đặt hàng thành công!</h2>
<p>Cảm ơn <?= e($order["name"]) ?> đã mua hàng.</p>
<p>Mã đơn hàng: <strong>#<?= (int)$order["id"] ?></strong></p>
<p class="fs-4 text-primary fw-bold"><?= number_format($order["total"],0,",",".") ?> đ</p>
<?php else: ?><h3>Không có thông tin đơn hàng</h3><?php endif; ?>
<a href="index.php" class="btn btn-primary align-self-center">Quay lại cửa hàng</a></div>
<?php require __DIR__ . "/../layout/footer.php"; ?>
