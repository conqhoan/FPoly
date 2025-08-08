<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - Cửa hàng</title>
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
        <h1>Thanh toán</h1>
        <?php if (!empty($_SESSION['cart'])): ?>
            <form action="index.php?controller=frontend&action=place_order" method="post">
                <div class="form-group">
                    <label for="name">Họ và tên:</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="address">Địa chỉ:</label>
                    <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="phone">Số điện thoại:</label>
                    <input type="tel" class="form-control" id="phone" name="phone" required>
                </div>
                
                <h3>Thông tin đơn hàng</h3>
                <ul class="list-group mb-3">
                    <?php $total_checkout_amount = 0; ?>
                    <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                        <?php $item_total = $item['price'] * $item['quantity']; ?>
                        <?php $total_checkout_amount += $item_total; ?>
                        <li class="list-group-item d-flex justify-content-between lh-condensed">
                            <div>
                                <h6 class="my-0"><?php echo htmlspecialchars($item['name']); ?> (x<?php echo htmlspecialchars($item['quantity']); ?>)</h6>
                                <small class="text-muted"><?php echo number_format($item['price']); ?> VNĐ/sản phẩm</small>
                            </div>
                            <span class="text-muted"><?php echo number_format($item_total); ?> VNĐ</span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Tổng cộng (VNĐ)</span>
                        <strong><?php echo number_format($total_checkout_amount); ?> VNĐ</strong>
                    </li>
                </ul>

                <button type="submit" class="btn btn-primary btn-lg btn-block">Đặt hàng</button>
            </form>
        <?php else: ?>
            <p>Không có sản phẩm nào trong giỏ hàng để thanh toán.</p>
            <a href="index.php?controller=frontend&action=home" class="btn btn-primary">Tiếp tục mua sắm</a>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/script.js"></script>
</body>
</html>