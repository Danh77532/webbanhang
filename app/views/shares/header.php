<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yu-Gi-Oh! Card Shop</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-ygo-wood shadow border-bottom border-gold-ygo">
        <div class="container-fluid px-4">
            <a class="navbar-brand font-weight-bold text-gold-ygo d-flex align-items-center" href="/webbanhang/Product/">
                <i class="fas fa-bolt mr-2 text-warning"></i> YU-GI-OH! SHOP
            </a>
            <button class="navbar-toggler border-gold-ygo" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item">
                        <a class="nav-link text-light hover-gold font-weight-bold" href="/webbanhang/Product/">
                            <i class="fas fa-layer-group mr-1"></i> Kho Bài Đơn
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light hover-gold font-weight-bold" href="/webbanhang/Product/add">
                            <i class="fas fa-plus-circle mr-1"></i> Thêm Sản Phẩm
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light hover-gold font-weight-bold" href="/webbanhang/Category/">
                            <i class="fas fa-tags mr-1"></i> Danh Sách Danh Mục
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light hover-gold font-weight-bold" href="/webbanhang/Category/add">
                            <i class="fas fa-folder-plus mr-1"></i> Thêm Danh Mục
                        </a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link btn btn-gold-ygo text-dark px-4 font-weight-bold shadow-sm" href="/webbanhang/Product/cart">
                            <i class="fas fa-shopping-bag mr-1"></i> Giỏ hàng
                            <?php 
                            if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])): 
                                $total_cards = 0;
                                foreach ($_SESSION['cart'] as $item) {
                                    if (isset($item['quantity']) && is_numeric($item['quantity'])) {
                                        $total_cards += (int)$item['quantity'];
                                    }
                                }
                                if ($total_cards > 0):
                            ?>
                                <span class="badge badge-dark ml-1 font-weight-bold text-gold-ygo">
                                    <?php echo $total_cards; ?>
                                </span>
                            <?php 
                                endif;
                            endif; 
                            ?>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container-fluid px-4 mt-4">

<style>
body {
    background-color: #ffffff !important;
    color: #1e293b;
    font-family: 'Roboto', sans-serif;
}

.bg-ygo-wood {
    background: linear-gradient(135deg, #613813 0%, #3d220a 100%) !important;
}

.border-gold-ygo {
    border-color: #ffd700 !important;
}

.text-gold-ygo {
    color: #ffd700 !important;
    text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.6);
}

.hover-gold:hover {
    color: #ffd700 !important;
    transition: color 0.2s ease-in-out;
}

.btn-gold-ygo {
    background: linear-gradient(135deg, #ffd700 0%, #cca100 100%);
    border: 1px solid #b38f00;
    color: #1a0f05 !important;
    border-radius: 4px;
    text-transform: uppercase;
}

.btn-gold-ygo:hover {
    background: linear-gradient(135deg, #ffe240 0%, #e6b500 100%);
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

.text-dark {
    color: #1a0f05 !important;
}
</style>