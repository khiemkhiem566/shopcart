<?php require __DIR__ . "/../layout/header.php"; ?>
<h2 class="page-title mb-4">Xác nhận đặt hàng</h2><div class="row g-4">
<div class="col-lg-7"><div class="card p-4"><h5 class="mb-3">Thông tin khách hàng</h5>
<form method="post" action="index.php?action=place-order">
<label class="form-label">Tên khách hàng</label>
<input name="customer_name" class="form-control form-control-lg mb-3" maxlength="150" required placeholder="Nhập họ và tên">
<button class="btn btn-success btn-lg w-100">Xác nhận đặt hàng</button></form></div></div>
<div class="col-lg-5"><div class="card p-4"><h5>Tóm tắt đơn hàng</h5>
<?php foreach ($cart as $item): ?><div class="d-flex justify-content-between my-2">
<span><?= e($item["name"]) ?> × <?= (int)$item["quantity"] ?></span>
<strong><?= number_format($item["price"]*$item["quantity"],0,",",".") ?> đ</strong></div><?php endforeach; ?>
<hr><div class="d-flex justify-content-between"><span>Tổng tiền</span>
<strong class="text-primary fs-4"><?= number_format($total,0,",",".") ?> đ</strong></div>
<a href="index.php?action=cart" class="btn btn-outline-secondary mt-3">Quay lại giỏ hàng</a></div></div></div>
<?php require __DIR__ . "/../layout/footer.php"; ?>
