<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2 border-bottom">
        <h1 class="h2 text-dark font-weight-bold">
            <i class="fas fa-credit-card text-primary mr-2"></i>Thông Tin Thanh Toán
        </h1>
        <a href="/webbanhang/Product/cart" class="btn btn-outline-secondary font-weight-bold shadow-sm px-3">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại giỏ hàng
        </a>
    </div>

    <div class="row">
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm border-0 rounded-lg p-4">
                <h5 class="text-dark font-weight-bold mb-4">
                    <i class="fas fa-user-edit text-muted mr-2"></i>Thông tin giao hàng
                </h5>
                <form method="POST" action="/webbanhang/Product/processCheckout">
                    <div class="form-group mb-3">
                        <label for="name" class="font-weight-bold text-secondary">Họ và tên <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0"><i class="fas fa-user text-muted"></i></span>
                            </div>
                            <input type="text" id="name" name="name" class="form-control border-left-0 pl-0" placeholder="Nhập đầy đủ họ tên" required>
                        </div>
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone" class="font-weight-bold text-secondary">Số điện thoại <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0"><i class="fas fa-phone text-muted"></i></span>
                            </div>
                            <input type="text" id="phone" name="phone" class="form-control border-left-0 pl-0" placeholder="Nhập số điện thoại nhận hàng" required>
                        </div>
                    </div>

                    <div class="form-group mb-4">
                        <label for="address" class="font-weight-bold text-secondary">Địa chỉ nhận hàng <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0"><i class="fas fa-map-marker-alt text-muted"></i></span>
                            </div>
                            <textarea id="address" name="address" class="form-control border-left-0 pl-0" rows="3" placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố" required></textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg btn-block font-weight-bold shadow-sm py-2">
                        <i class="fas fa-check-circle mr-1"></i> Xác nhận thanh toán
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-lg bg-light p-4 position-sticky" style="top: 20px;">
                <h5 class="text-dark font-weight-bold mb-4 pb-2 border-bottom">Đơn hàng của bạn</h5>
                
                <?php if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])): ?>
                    <div class="mb-4" style="max-height: 240px; overflow-y: auto;">
                        <?php 
                        $totalCartPrice = 0;
                        foreach ($_SESSION['cart'] as $id => $item): 
                            $subtotal = (float)$item['price'] * (int)$item['quantity'];
                            $totalCartPrice += $subtotal;
                        ?>
                            <div class="d-flex align-items-center mb-3 pr-2">
                                <div class="rounded bg-white d-flex align-items-center justify-content-center overflow-hidden border" style="width: 50px; height: 50px; min-width: 50px;">
                                    <?php if (!empty($item['image'])): ?>
                                        <img src="/webbanhang/<?php echo ltrim($item['image'], '/'); ?>" alt="Product" class="w-100 h-100" style="object-fit: cover;">
                                    <?php else: ?>
                                        <i class="far fa-image text-muted small"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="ml-3 flex-grow-1">
                                    <h6 class="text-dark font-weight-bold mb-0 text-truncate" style="max-width: 180px;">
                                        <?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h6>
                                    <span class="small text-muted">Số lượng: <?php echo $item['quantity']; ?></span>
                                </div>
                                <div class="text-right ml-2">
                                    <span class="font-weight-bold text-secondary small"><?php echo number_format($subtotal, 0, ',', '.'); ?>đ</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <hr class="my-3">
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Tạm tính:</span>
                        <span class="font-weight-bold text-secondary"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <span class="text-muted">Phí vận chuyển:</span>
                        <span class="text-success font-weight-bold">Miễn phí</span>
                    </div>
                    
                    <hr class="my-3">
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-dark font-weight-bold h5 mb-0">Tổng tiền:</span>
                        <span class="text-danger font-weight-bold h4 mb-0"><?php echo number_format($totalCartPrice, 0, ',', '.'); ?>đ</span>
                    </div>
                <?php else: ?>
                    <p class="text-muted text-center mb-0">Không có sản phẩm nào trong giỏ hàng.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.input-group-text {
    border-radius: 0.3rem 0 0 0.3rem;
}
.form-control {
    border-radius: 0 0.3rem 0.3rem 0;
}
.form-control:focus {
    box-shadow: none;
    border-color: #ced4da;
}
::-webkit-scrollbar {
    width: 6px;
}
::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 10px;
}
::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}
</style>

<?php include 'app/views/shares/footer.php'; ?>