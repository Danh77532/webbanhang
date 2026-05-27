<?php include 'app/views/shares/header.php'; ?>

<div class="container my-5 py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 text-center">
            <div class="card shadow-sm border-0 rounded-lg p-5 bg-white ygo-success-card">
                <div class="mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center bg-gold-ygo text-dark rounded-circle shadow animate-success" style="width: 90px; height: 90px;">
                        <i class="fas fa-check fa-3x"></i>
                    </div>
                </div>

                <h1 class="h2 font-weight-bold text-wood mb-3">GIAO DỊCH THÀNH CÔNG!</h1>
                
                <p class="text-muted lead mb-4 px-3" style="font-size: 16px; line-height: 1.6;">
                    Cảm ơn Bài Thủ đã tin tưởng và xây dựng bộ bài tại hệ thống. Các lá bài quý hiếm của bạn đã được niêm phong và sẵn sàng chuyển giao.
                </p>

                <div class="bg-light-wood rounded-lg p-4 mb-4 text-center mx-3 border border-wood-light">
                    <div class="text-wood font-weight-bold mb-2">Trạng thái bộ bài (Deck)</div>
                    <span class="badge badge-wood-rarity px-3 py-2 uppercase font-weight-bold">
                        <i class="fas fa-shield-alt mr-1"></i>Đã gửi thông tin
                    </span>
                </div>

                <div class="d-flex flex-column gap-2 px-3">
                    <a href="/webbanhang/Product/" class="btn btn-blue-buy font-weight-bold text-uppercase py-2.5 shadow-sm hover-scale">
                        <i class="fas fa-layer-group mr-2"></i> Quay lại kho bài
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.text-wood {
    color: #3d220a !important;
}

.bg-gold-ygo {
    background: linear-gradient(135deg, #ffd700 0%, #cca100 100%);
}

.ygo-success-card {
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 10px 25px rgba(61, 34, 10, 0.08) !important;
}

.bg-light-wood {
    background-color: #fdfbf7;
}

.border-wood-light {
    border-color: #f1ece4 !important;
}

.badge-wood-rarity {
    background-color: #3d220a;
    color: #ffd700;
    border-radius: 4px;
    font-size: 12px;
    letter-spacing: 0.5px;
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

.hover-scale {
    transition: transform 0.2s ease;
}

.hover-scale:hover {
    transform: scale(1.03);
}

.animate-success {
    animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
}

@keyframes popIn {
    0% { transform: scale(0); }
    100% { transform: scale(1); }
}

.gap-2 {
    gap: 0.5rem;
}
</style>

<?php include 'app/views/shares/footer.php'; ?>