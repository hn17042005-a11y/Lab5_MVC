<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Thumbnail ảnh */
        .product-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        /* Hover highlight */
        .table-hover tbody tr:hover {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body class="container my-4">

    <h2 class="mb-4">📦 Danh sách sản phẩm</h2>

    <a href="index.php?page=product-add" class="btn btn-success mb-3">➕ Thêm mới</a>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Giá</th>
                    <th>Hình ảnh</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr class="text-center">
                    <td><?= $p['id'] ?></td>
                    <td class="text-start"><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= number_format($p['price'], 0, ',', '.') ?> ₫</td>
                    <td>
                        <img src="<?= !empty($p['image']) ? $p['image'] : 'default.jpg' ?>" 
                             alt="<?= htmlspecialchars($p['name']) ?>" class="product-img">
                    </td>
                    <td>
                        <a class="btn btn-info btn-sm mb-1" href="index.php?page=product-detail&id=<?= $p['id'] ?>">Xem</a>
                        <a class="btn btn-warning btn-sm mb-1" href="index.php?page=product-edit&id=<?= $p['id'] ?>">Sửa</a>
                        <a class="btn btn-danger btn-sm mb-1"
                           onclick="return confirm('Xóa thật không?')"
                           href="index.php?page=product-delete&id=<?= $p['id'] ?>">Xóa</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($products)): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Chưa có sản phẩm nào.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</body>
</html>
