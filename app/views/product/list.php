<?php include 'app/views/shares/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4 pb-2 border-bottom">
        <h1 class="h2 text-dark font-weight-bold">Danh Sách Sản Phẩm</h1>
        <a href="/webbanhang/Product/add" class="btn btn-success shadow-sm font-weight-bold px-3">
            <i class="fas fa-plus-circle mr-1"></i> Thêm sản phẩm mới
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col mb-4">
                <div class="card h-100 shadow-sm border-0 rounded-lg overflow-hidden position-relative btn-light transition-card">
                    <div class="position-relative bg-light d-flex align-items-center justify-content-center" style="height: 220px; overflow: hidden;">
                        <?php if (isset($product->image) && !empty($product->image)): ?>
                            <img src="/webbanhang/<?php echo ltrim($product->image, '/'); ?>" alt="Product Image" class="w-100 h-100" style="object-fit: cover;">
                        <?php else: ?>
                            <div class="text-center text-muted">
                                <i class="far fa-image fa-3x mb-2"></i>
                                <p class="small mb-0">Chưa có hình ảnh</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column p-3">
                        <span class="badge badge-secondary align-self-start mb-2 px-2 py-1 text-uppercase font-weight-bold" style="font-size: 10px; letter-spacing: 0.5px;">
                            <?php echo htmlspecialchars($product->category_name ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                        <h5 class="card-title mb-1 font-weight-bold text-dark" style="font-size: 16px; line-height: 1.4; height: 44px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-decoration-none text-dark hover-primary">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h5>

                        <p class="card-text text-muted small mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 36px;">
                            <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <div class="mt-auto pt-2 border-top">
                            <div class="text-danger font-weight-bold" style="font-size: 18px;">
                                <?php echo number_format((float)$product->price, 0, ',', '.'); ?> <span style="font-size: 14px;">VND</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-top-0 p-3 d-flex gap-2 justify-content-between">
                        <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-outline-warning btn-sm flex-fill mr-1 font-weight-bold">
                            Sửa
                        </a>
                        <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>" class="btn btn-outline-danger btn-sm flex-fill ml-1 font-weight-bold" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                            Xóa
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.transition-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    border: 1px solid rgba(0,0,0,.08) !important;
}
.transition-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
}
.hover-primary:hover {
    color: #007bff !important;
}
.gap-2 {
    gap: 0.5rem;
}
</style>

<?php include 'app/views/shares/footer.php'; ?>