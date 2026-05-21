<?php include 'app/views/shares/header.php'; ?>

<div class="row justify-content-center shadow-sm p-3 mb-5 bg-white rounded border">
    <div class="col-md-10">
        <div class="d-flex justify-content-between align-items-center my-3 pb-2 border-bottom">
            <h1 class="h3 text-primary font-weight-bold">Thêm Sản Phẩm Mới</h1>
            <a href="/webbanhang/Product" class="btn btn-outline-secondary btn-sm">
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

        <form method="POST" action="/webbanhang/Product/save" enctype="multipart/form-data" novalidate>
            <div class="form-row">
                <div class="form-group col-md-8">
                    <label for="name" class="font-weight-bold text-secondary">Tên sản phẩm</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Nhập tên sản phẩm..." required>
                </div>
                <div class="form-group col-md-4">
                    <label for="price" class="font-weight-bold text-secondary">Giá bán (VND)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01" placeholder="0.00" required>
                </div>
            </div>

            <div class="form-group">
                <label for="category_id" class="font-weight-bold text-secondary">Danh mục</label>
                <select id="category_id" name="category_id" class="form-control" required>
                    <option value="" disabled selected>-- Chọn danh mục sản phẩm --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?php echo $category->id; ?>">
                            <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="description" class="font-weight-bold text-secondary">Mô tả sản phẩm</label>
                <textarea id="description" name="description" class="form-control" rows="4" placeholder="Nhập mô tả chi tiết..." required></textarea>
            </div>

            <div class="form-group mb-4">
                <label for="image" class="font-weight-bold text-secondary">Hình ảnh minh họa</label>
                <div class="custom-file">
                    <input type="file" id="image" name="image" class="custom-file-input" onchange="previewFile()">
                    <label class="custom-file-label" for="image">Chọn tệp hình ảnh...</label>
                </div>
                <div class="mt-3 text-center">
                    <img id="previewImg" src="#" alt="Xem trước ảnh" class="img-thumbnail d-none" style="max-height: 200px; object-fit: contain;">
                </div>
            </div>

            <hr>

            <div class="d-flex justify-content-end mb-3">
                <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                    Lưu sản phẩm
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function previewFile() {
    const preview = document.getElementById('previewImg');
    const file = document.getElementById('image').files[0];
    const reader = new FileReader();

    reader.addEventListener("load", function () {
        preview.src = reader.result;
        preview.classList.remove('d-none');
    }, false);

    if (file) {
        reader.readAsDataURL(file);
        document.querySelector('.custom-file-label').textContent = file.name;
    }
}
</script>

<?php include 'app/views/shares/footer.php'; ?>