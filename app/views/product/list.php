<?php include 'app/views/shares/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4 pb-3 border-bottom border-wood">
        <h1 class="h2 font-weight-bold text-wood mesh-title">
            <i class="fas fa-layer-group mr-2 text-gold-accent animate-pulse"></i>KHO BÀI ĐƠN (SINGLES)
        </h1>
        <a href="/webbanhang/Product/add" class="btn btn-blue-ygo shadow-sm font-weight-bold px-4 py-2 hover-scale">
            <i class="fas fa-plus-circle mr-1"></i> Thêm sản phẩm mới
        </a>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
        <?php foreach ($products as $product): ?>
            <div class="col mb-4">
                <div class="card h-100 border-0 rounded-lg overflow-hidden position-relative ygo-light-card">
                    <div class="position-relative card-image-wrapper d-flex align-items-center justify-content-center p-3">
                        <div class="card-glow-overlay"></div>
                        <?php if (isset($product->image) && !empty($product->image)): ?>
                            <img src="/webbanhang/<?php echo ltrim($product->image, '/'); ?>" alt="YGO Card" class="w-100 h-100 ygo-img-fluid">
                        <?php else: ?>
                            <div class="text-center text-muted py-5">
                                <i class="fas fa-id-card fa-4x mb-2 text-muted"></i>
                                <p class="small mb-0 font-weight-bold">Chưa cập nhật hình ảnh</p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="card-body d-flex flex-column p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge badge-wood-rarity text-uppercase font-weight-bold">
                                <i class="fas fa-star mr-1 text-warning"></i><?php echo htmlspecialchars($product->category_name ?? 'Normal', ENT_QUOTES, 'UTF-8'); ?>
                            </span>
                        </div>

                        <h5 class="card-title mb-1 font-weight-bold ygo-title-link" style="font-size: 16px; line-height: 1.4; height: 44px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                            <a href="/webbanhang/Product/show/<?php echo $product->id; ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8'); ?>
                            </a>
                        </h5>

                        <p class="card-text text-muted small mb-3 ygo-lore-text" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; height: 36px;">
                            <?php echo htmlspecialchars($product->description, ENT_QUOTES, 'UTF-8'); ?>
                        </p>

                        <div class="mt-auto pt-2 border-top border-light">
                            <div class="text-wood-price font-weight-bold" style="font-size: 20px;">
                                <?php echo number_format((float)$product->price, 0, ',', '.'); ?> <span class="ygo-currency">VND</span>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-top-0 p-3 d-flex flex-column gap-2">
                        <div class="d-flex w-100 mb-2">
                            <a href="/webbanhang/Product/edit/<?php echo $product->id; ?>" class="btn btn-outline-wood btn-sm flex-fill mr-1 font-weight-bold text-center">
                                <i class="fas fa-edit mr-1"></i>Sửa
                            </a>
                            <a href="/webbanhang/Product/delete/<?php echo $product->id; ?>" class="btn btn-outline-danger btn-sm flex-fill ml-1 font-weight-bold text-center" onclick="return confirm('Bạn có chắc chắn muốn xóa thẻ bài này?');">
                                <i class="fas fa-trash-alt mr-1"></i>Xóa
                            </a>
                        </div>
                        <a href="/webbanhang/Product/addToCart/<?php echo $product->id; ?>" class="btn btn-blue-buy w-100 font-weight-bold text-uppercase shadow-sm">
                            <i class="fas fa-plus mr-1"></i> Thêm sản phẩm
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
.border-wood {
    border-bottom: 2px solid #613813 !important;
}

.text-wood {
    color: #3d220a !important;
}

.text-gold-accent {
    color: #cca100 !important;
}

.ygo-light-card {
    background: #ffffff;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.card-image-wrapper {
    background: linear-gradient(135deg, #fdfbf7 0%, #f5efe6 100%);
    height: 260px;
    overflow: hidden;
    border-bottom: 1px solid #f1ece4;
}

.ygo-img-fluid {
    object-fit: contain;
    filter: drop-shadow(0px 6px 10px rgba(61, 34, 10, 0.15));
    transition: transform 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    z-index: 2;
}

.card-glow-overlay {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 50% 50%, rgba(97, 56, 19, 0.08) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.3s ease;
    z-index: 1;
}

.ygo-light-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 30px rgba(61, 34, 10, 0.12) !important;
}

.ygo-light-card:hover .ygo-img-fluid {
    transform: scale(1.08) translateY(-4px) rotate(1deg);
}

.ygo-light-card:hover .card-glow-overlay {
    opacity: 1;
}

.badge-wood-rarity {
    background-color: #3d220a;
    color: #ffd700;
    font-size: 11px;
    letter-spacing: 0.5px;
    padding: 5px 10px;
    border-radius: 4px;
}

.ygo-title-link a {
    color: #1e293b !important;
    transition: color 0.2s ease;
}

.ygo-title-link a:hover {
    color: #613813 !important;
}

.ygo-lore-text {
    font-style: italic;
    color: #64748b;
}

.text-wood-price {
    color: #b45309;
    font-family: 'Segoe UI', Roboto, sans-serif;
}

.ygo-currency {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
}

.btn-blue-ygo {
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    border: none;
    color: white !important;
}

.btn-blue-ygo:hover {
    background: linear-gradient(135deg, #172554 0%, #2563eb 100%);
}

.btn-blue-buy {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    border: none;
    color: white !important;
    font-size: 13px;
    letter-spacing: 0.5px;
    padding: 9px;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.btn-blue-buy:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
}

.btn-outline-wood {
    color: #3d220a !important;
    border-color: #a18262 !important;
    background-color: transparent;
}

.btn-outline-wood:hover {
    background-color: #f5efe6 !important;
}

.hover-scale {
    transition: transform 0.2s ease;
}
.hover-scale:hover {
    transform: scale(1.03);
}

.animate-pulse {
    animation: pulse 2s infinite;
}
@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.06); }
    100% { transform: scale(1); }
}

.gap-2 {
    gap: 0.5rem;
}
</style>

<?php include 'app/views/shares/footer.php'; ?>