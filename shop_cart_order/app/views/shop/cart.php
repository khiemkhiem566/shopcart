<?php require __DIR__ . "/../layout/header.php"; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h2 class="page-title">Giỏ hàng của bạn</h2><p class="text-secondary">Kiểm tra sản phẩm trước khi đặt hàng.</p></div>
<a href="index.php" class="btn btn-outline-primary">Tiếp tục mua sắm</a></div>
<div class="card p-3 p-md-4">
<?php if ($cart): ?><div class="table-responsive"><table class="table align-middle">
<thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>Số lượng</th><th>Thành tiền</th><th></th></tr></thead><tbody>
<?php foreach ($cart as $item): ?><tr>
<td><?= e($item["name"]) ?></td><td><?= number_format($item["price"],0,",",".") ?> đ</td>
<td><?= (int)$item["quantity"] ?></td>
<td class="fw-bold"><?= number_format($item["price"]*$item["quantity"],0,",",".") ?> đ</td>
<td><form method="post" action="index.php?action=remove" onsubmit="return confirm('Xóa sản phẩm này?')">
<input type="hidden" name="product_id" value="<?= (int)$item["id"] ?>"><button class="btn btn-sm btn-outline-danger">Xóa</button></form></td>
</tr><?php endforeach; ?></tbody></table></div>
<div class="d-flex justify-content-between border-top pt-3"><strong>Tổng tiền</strong>
<strong class="fs-4 text-primary"><?= number_format($total,0,",",".") ?> đ</strong></div>
<div class="text-end mt-3"><a href="index.php?action=checkout" class="btn btn-success btn-lg">Tiến hành đặt hàng</a></div>
<?php else: ?><div class="text-center py-5"><div class="display-4">🛒</div><h5>Giỏ hàng đang trống</h5>
<a href="index.php" class="btn btn-primary">Quay lại cửa hàng</a></div><?php endif; ?>
</div><?php require __DIR__ . "/../layout/footer.php"; ?>
