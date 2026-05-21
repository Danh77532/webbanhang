<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="card shadow-sm border-0 rounded-lg overflow-hidden bg-white">
        <div class="row no-gutters">
            <div class="col-md-5 bg-light d-flex align-items-center justify-content-center p-4 border-right" style="min-height: 350px;">
                <?php if (isset($product->image) && !empty($product->image)): ?>
                    <img src="/webbanhang/<?php echo ltrim($product->image, '/'); ?>" alt="<?php echo htmlspecialchars($product->name ?? 'Product Image', ENT_QUOTES, 'UTF-8'); ?>" class="img-fluid rounded shadow-sm" style="max-height: 400px; object-fit: contain; width: 100%;">
                <?php else: ?>
                    <div class="text-center text-muted py-5">
                        <i class="far fa-image fa-4x mb-3 text-secondary"></i>
                        <p class="mb-0 font-weight-bold">Sản phẩm chưa có hình ảnh</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="col-md-7 d-flex flex-column justify-content-center p-4 p-lg-5">
                <div class="mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 mb-3">
                            <li class="breadcrumb-item"><a href="/webbanhang/Product" class="text-decoration-none">Sản phẩm</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Chi tiết</li>
                        </ol>
                    </nav>
                    <h1 class="h2 font-weight-bold text-dark mb-3">
                        <?php echo htmlspecialchars($product->name ?? 'Không có tên sản phẩm', ENT_QUOTES, 'UTF-8'); ?>
                    </h1>
                    <div class="h3 font-weight-bold text-danger my-3">
                        <?php echo isset($product->price) ? number_format((float)$product->price, 0, ',', '.') : '0'; ?> <span style="font-size: 18px;">VND</span>
                    </div>
                </div>

                <div class="card border-0 bg-light rounded-lg p-3 mb-4">
                    <h5 class="font-weight-bold text-secondary mb-2" style="font-size: 14px; letter-spacing: 0.5px; text-uppercase;">Mô tả sản phẩm</h5>
                    <p class="card-text text-muted mb-0" style="line-height: 1.6; white-space: pre-line;">
                        <?php echo htmlspecialchars($product->description ?? 'Chưa có mô tả cho sản phẩm này.', ENT_QUOTES, 'UTF-8'); ?>
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-3 align-items-center pt-3 border-top mt-auto">
                    <a href="/webbanhang/Product/addToCart/<?php echo $product->id ?? ''; ?>" class="btn btn-success btn-lg px-4 shadow-sm font-weight-bold mr-3 my-1">
                        <i class="fas fa-shopping-cart mr-2"></i> Thêm vào giỏ hàng
                    </a>
                    <a href="/webbanhang/Product" class="btn btn-outline-secondary btn-lg px-4 my-1 font-weight-bold">
                        Quay lại danh sách
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.gap-3 {
    gap: 1rem;
}
.rounded-lg {
    border-radius: 0.5rem !important;
}
.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    font-size: 18px;
    line-height: 1;
    vertical-align: middle;
}
</style>

<?php include 'app/views/shares/footer.php'; ?>