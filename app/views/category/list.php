<?php include 'app/views/shares/header.php'; ?>

<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center my-4 pb-2 border-bottom">
        <h1 class="h2 text-dark font-weight-bold">Danh Sách Danh Mục</h1>
        <a href="/webbanhang/Category/add" class="btn btn-success shadow-sm font-weight-bold px-3">
            <i class="fas fa-plus-circle mr-1"></i> Thêm danh mục mới
        </a>
    </div>

    <div class="card shadow-sm border-0 rounded-lg overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="thead-dark text-uppercase" style="font-size: 12px; letter-spacing: 0.5px;">
                    <tr>
                        <th scope="col" class="pl-4" style="width: 10%;">ID</th>
                        <th scope="col" style="width: 30%;">Tên danh mục</th>
                        <th scope="col" style="width: 40%;">Mô tả</th>
                        <th scope="col" class="text-center pr-4" style="width: 20%;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categories)): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td class="pl-4 font-weight-bold text-secondary">
                                    #<?php echo $category->id; ?>
                                </td>
                                <td>
                                    <span class="font-weight-bold text-dark" style="font-size: 15px;">
                                        <?php echo htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8'); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="text-muted small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.6;">
                                        <?php echo !empty($category->description) ? htmlspecialchars($category->description, ENT_QUOTES, 'UTF-8') : '<em class="text-light-muted">Chưa có mô tả</em>'; ?>
                                    </span>
                                </td>
                                <td class="text-center pr-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="/webbanhang/Category/edit/<?php echo $category->id; ?>" class="btn btn-sm btn-outline-warning font-weight-bold mr-1 px-3">
                                            Sửa
                                        </a>
                                        <a href="/webbanhang/Category/delete/<?php echo $category->id; ?>" class="btn btn-sm btn-outline-danger font-weight-bold ml-1 px-3" onclick="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');">
                                            Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                <i class="fas fa-folder-open fa-3x mb-3 text-secondary"></i>
                                <p class="mb-0 font-weight-bold">Không tìm thấy danh mục nào trong hệ thống.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.rounded-lg {
    border-radius: 0.5rem !important;
}
.table th, .table td {
    vertical-align: middle !important;
}
.text-light-muted {
    color: #adb5bd;
    font-style: italic;
}
.gap-2 {
    gap: 0.5rem;
}
</style>

<?php include 'app/views/shares/footer.php'; ?>