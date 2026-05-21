<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center shadow-sm p-3 mb-5 bg-white rounded border">
    <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center my-3 pb-2 border-bottom">
            <h1 class="h3 text-success font-weight-bold">Thêm Danh Mục Mới</h1>
            <a href="/webbanhang/Category" class="btn btn-outline-secondary btn-sm">
                Quay lại danh sách
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0 pl-3">
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" action="/webbanhang/Category/save" novalidate>
            <div class="form-group">
                <label for="name" class="font-weight-bold text-secondary">Tên danh mục</label>
                <input type="text" id="name" name="name" class="form-control" placeholder="Nhập tên danh mục (ví dụ: Điện thoại, Laptop...)" required>
            </div>
            
            <div class="form-group mb-4">
                <label for="description" class="font-weight-bold text-secondary">Mô tả danh mục</label>
                <textarea id="description" name="description" class="form-control" rows="4" placeholder="Nhập mô tả ngắn về danh mục này..."></textarea>
            </div>

            <hr>

            <div class="d-flex justify-content-end mb-3">
                <button type="submit" class="btn btn-success px-4 font-weight-bold">
                    Lưu danh mục
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'app/views/shares/footer.php'; ?>