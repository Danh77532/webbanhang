<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom border-wood">
        <h1 class="h2 font-weight-bold text-wood mesh-title">
            <i class="fas fa-shopping-bag text-gold-accent mr-2 animate-pulse"></i>Giỏ Hàng Của Bạn
        </h1>
        <a href="/webbanhang/Product" class="btn btn-outline-wood font-weight-bold shadow-sm px-3 hover-scale">
            <i class="fas fa-arrow-left mr-1"></i> Tiếp tục mua sắm
        </a>
    </div>

    <?php if (!empty($cart)): ?>
        <div class="row">
            <div class="col-lg-8 mb-4">
                <div class="card shadow-sm border-0 rounded-lg overflow-hidden ygo-light-card">
                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap mb-0 align-middle">
                            <thead class="bg-ygo-wood-footer text-gold-ygo font-weight-bold">
                                <tr>
                                    <th scope="col" class="border-0 px-4 py-3" style="width: 40%;">Sản phẩm</th>
                                    <th scope="col" class="border-0 text-center py-3" style="width: 20%;">Giá bán</th>
                                    <th scope="col" class="border-0 text-center py-3" style="width: 15%;">Số lượng</th>
                                    <th scope="col" class="border-0 text-right py-3" style="width: 15%;">Thành tiền</th>
                                    <th scope="col" class="border-0 text-center px-4 py-3" style="width: 10%;">Hành động</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                <?php 
                                $totalCartPrice = 0;
                                foreach ($cart as $id => $item): 
                                    $itemPrice = (float)$item['price'];
                                    $itemQuantity = (int)$item['quantity'];
                                    $subtotal = $itemPrice * $itemQuantity;
                                    $totalCartPrice += $subtotal;
                                ?>
                                    <tr class="ygo-cart-item">
                                        <td class="px-4 py-3 align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded bg-light d-flex align-items-center justify-content-center overflow-hidden border" style="width: 65px; height: 85px; min-width: 65px;">
                                                    <?php if (!empty($item['image'])): ?>
                                                        <img src="/webbanhang/<?php echo ltrim($item['image'], '/'); ?>" alt="Product Image" class="w-100 h-100" style="object-fit: contain; filter: drop-shadow(0px 2px 4px rgba(0,0,0,0.1));">
                                                    <?php else: ?>
                                                        <i class="far fa-image text-muted"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ml-3">
                                                    <h6 class="text-dark font-weight-bold mb-0 text-truncate" style="max-width: 180px;">
                                                        <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                                    </h6>
                                                    <span class="badge badge-wood-rarity small px-2 py-0.5 mt-1" style="font-size: 10px;">Thẻ Bài</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle font-weight-bold text-wood">
                                            <?php echo number_format($itemPrice, 0, ',', '.'); ?>đ
                                        </td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-light border px-3 py-2 font-weight-bold" style="font-size: 14px;">
                                                <?php echo htmlspecialchars($itemQuantity, ENT_QUOTES, 'UTF-8'); ?>
                                            </span>
                                        </td>
                                        <td class="text-right align-middle font-weight-bold text-wood-price">
                                            <?php echo number_format($subtotal, 0, ',', '.'); ?>đ
                                        </td>
                                        <td class="text-center align-middle px-4">
                                            <a href="/webbanhang/Product/removeFromCart/<?php echo $id; ?>" class="btn btn-outline-danger-soft btn-sm rounded-circle p-2 hover-scale d-inline-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px;" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?');" title="Xóa khỏi giỏ hàng">
                                                <i class="fas fa-trash-alt"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm border-0 rounded-lg p-4 position-sticky bg-white ygo-light-card" style="top: 20px;">
                    <h5 class="text-wood font-weight-bold mb-4 pb-2 border-bottom">Tóm tắt đơn hàng</h5>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Tạm tính:</span>
                        <span class="font-weight-bold text-wood"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted">Phí vận chuyển:</span>
                        <span class="text-success font-weight-bold">Miễn phí</span>
                    </div>
                    
                    <hr class="my-3">
                    
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-dark font-weight-bold h5 mb-0">Tổng cộng:</span>
                        <span class="text-wood-price font-weight-bold h4 mb-0"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>

                    <a href="/webbanhang/Product/checkout" class="btn btn-blue-buy btn-block btn-lg font-weight-bold shadow-sm py-2.5 uppercase hover-scale">
                        Tiến hành thanh toán <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card shadow-sm border-0 rounded-lg p-5 text-center bg-light my-5">
            <div class="text-muted mb-4 animate-pulse">
                <i class="fas fa-shopping-basket fa-4x opacity-50"></i>
            </div>
            <h4 class="text-dark font-weight-bold mb-2">Giỏ hàng của bạn đang trống</h4>
            <p class="text-muted mb-4">Hãy chọn thêm sản phẩm vào giỏ hàng trước khi thực hiện thanh toán.</p>
            <div>
                <a href="/webbanhang/Product" class="btn btn-blue-buy font-weight-bold px-4 py-2 shadow-sm uppercase hover-scale">
                    <i class="fas fa-shopping-bag mr-2"></i>Mua sắm ngay
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.border-wood {
    border-bottom: 2px solid #613813 !important;
}

.text-wood {
    color: #3d220a !important;
}

.text-wood-price {
    color: #b45309 !important;
}

.text-gold-accent {
    color: #cca100 !important;
}

.bg-ygo-wood-footer {
    background: linear-gradient(135deg, #3d220a 0%, #241405 100%) !important;
}

.text-gold-ygo {
    color: #ffd700 !important;
}

.ygo-light-card {
    background: #ffffff;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.ygo-cart-item {
    transition: background-color 0.2s ease;
}

.ygo-cart-item:hover {
    background-color: #fdfbf7;
}

.badge-wood-rarity {
    background-color: #3d220a;
    color: #ffd700;
    border-radius: 4px;
}

.btn-outline-wood {
    color: #3d220a !important;
    border-color: #a18262 !important;
    background-color: transparent;
    transition: all 0.2s ease;
}

.btn-outline-wood:hover {
    background-color: #f5efe6 !important;
    color: #3d220a !important;
}

.btn-blue-buy {
    background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
    border: none;
    color: white !important;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.btn-blue-buy:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
    box-shadow: 0 6px 15px rgba(37, 99, 235, 0.3);
}

.btn-outline-danger-soft {
    color: #ef4444 !important;
    border-color: #fecaca !important;
    background-color: transparent;
    transition: all 0.2s ease;
}

.btn-outline-danger-soft:hover {
    background-color: #fef2f2 !important;
    border-color: #ef4444 !important;
}

.table-centered td, .table-centered th {
    vertical-align: middle !important;
}

.opacity-50 {
    opacity: 0.5;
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
</style>
<?php include 'app/views/shares/footer.php'; ?>