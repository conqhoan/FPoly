<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết sản phẩm - Cửa hàng</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <a class="navbar-brand" href="index.php">Cửa hàng</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=frontend&action=home">Trang chủ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=frontend&action=cart">Giỏ hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=admin&action=login">Admin</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if ($product): ?>
            <div class="row">
                <div class="col-md-6">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="col-md-6">
                    <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                    <p class="lead">Giá: <?php echo number_format($product['price']); ?> VNĐ</p>
                    <p>Mô tả: <?php echo htmlspecialchars($product['description']); ?></p>
                    <p>Số lượng còn lại: <?php echo htmlspecialchars($product['stock']); ?></p>
                    <form action="index.php?controller=frontend&action=add_to_cart" method="post">
                        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                        <div class="form-group">
                            <label for="quantity">Số lượng:</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="<?php echo htmlspecialchars($product['stock']); ?>" style="width: 100px;">
                        </div>
                        <button type="submit" class="btn btn-primary">Thêm vào giỏ</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <p>Sản phẩm không tồn tại.</p>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/script.js"></script>
</body>
</html>