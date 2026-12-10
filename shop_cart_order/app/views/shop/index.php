<?php
require __DIR__ . "/../layout/header.php";

// Tự động chọn ảnh theo tên sản phẩm
function getProductImage($name)
{
    $name = mb_strtolower($name, 'UTF-8');

    if (str_contains($name, 'chuột') || str_contains($name, 'logitech')) {
        return 'mouse.svg';
    }

    if (str_contains($name, 'laptop') || str_contains($name, 'asus')) {
        return 'laptop.svg';
    }

    if (str_contains($name, 'samsung') || str_contains($name, 'iphone')) {
        return 'phone.svg';
    }

    if (str_contains($name, 'tai nghe') || str_contains($name, 'headphone')) {
        return 'headphones.svg';
    }

    if (str_contains($name, 'bàn phím') || str_contains($name, 'keyboard')) {
        return 'keyboard.svg';
    }

    return 'phone.svg';
}
?>

<!-- BANNER -->
<section class="hero mb-4">
    <h1 class="fw-bold">Mua sắm dễ dàng mỗi ngày</h1>
    <p class="mb-0">
        Chào mừng bạn đến với cửa hàng SHOP ONLINE.
        Chọn sản phẩm yêu thích và mua sắm ngay hôm nay!
    </p>
</section>

<!-- TIÊU ĐỀ -->
<div class="d-flex justify-content-between align-items-center mb-3">

    <h2 class="page-title">
        Danh sách sản phẩm
    </h2>

    <a href="index.php?action=cart" class="btn btn-primary">
        Xem giỏ hàng
    </a>

</div>

<!-- DANH SÁCH SẢN PHẨM -->
<div class="row g-4">

    <?php foreach ($products as $p): ?>

        <?php
        $image = getProductImage($p['name']);
        ?>

        <div class="col-sm-6 col-lg-4">

            <div class="card p-3 h-100">

                <!-- ẢNH SẢN PHẨM -->
                <div class="text-center mb-3" style="background:#eaf1fb; border-radius:12px; padding:10px;">

                    <img src="images/<?= e($image) ?>" alt="<?= e($p['name']) ?>" style="
                            width:100%;
                            height:180px;
                            object-fit:contain;
                        " onerror="this.src='images/phone.svg'">

                </div>

                <!-- TÊN SẢN PHẨM -->
                <h5 class="fw-bold">
                    <?= e($p['name']) ?>
                </h5>

                <!-- GIÁ -->
                <div class="price fs-5 mb-2">
                    <?= number_format($p['price'], 0, ',', '.') ?> đ
                </div>

                <!-- SỐ LƯỢNG -->
                <p class="text-secondary">
                    Còn <?= (int) $p['quantity'] ?> sản phẩm
                </p>

                <!-- NÚT THÊM GIỎ HÀNG -->
                <form method="POST" action="index.php?action=add" class="mt-auto">

                    <input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">

                    <button type="submit" class="btn btn-primary w-100">
                        + Thêm vào giỏ hàng
                    </button>

                </form>

            </div>

        </div>

    <?php endforeach; ?>

    <?php if (empty($products)): ?>

        <div class="col-12">
            <div class="alert alert-warning text-center">
                Hiện chưa có sản phẩm nào!
            </div>
        </div>

    <?php endif; ?>

</div>

<?php require __DIR__ . "/../layout/footer.php"; ?>