<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Cửa hàng</title>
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
                <li class="nav-item active">
                    <a class="nav-link" href="index.php?controller=frontend&action=cart">Giỏ hàng</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=admin&action=login">Admin</a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="container mt-4">
        <h1>Giỏ hàng của bạn</h1>
        <?php
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        if (!empty($cart)): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Hình ảnh</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Tổng cộng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $total_cart_amount = 0; ?>
                    <?php foreach ($cart as $id => $item): ?>
                        <?php if (!is_array($item)) continue; ?>
                        <?php $item_total = $item['price'] * $item['quantity']; ?>
                        <?php $total_cart_amount += $item_total; ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td><img src="<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" style="width: 50px;"></td>
                            <td><?php echo number_format($item['price']); ?> VNĐ</td>
                            <td>
                                <form action="index.php?controller=frontend&action=update_cart" method="post" class="form-inline">
                                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                                    <input type="number" name="quantity" value="<?php echo htmlspecialchars($item['quantity']); ?>" min="1" class="form-control form-control-sm" style="width: 70px;">
                                    <button type="submit" class="btn btn-sm btn-secondary ml-2">Cập nhật</button>
                                </form>
                            </td>
                            <td><?php echo number_format($item_total); ?> VNĐ</td>
                            <td>
                                <a href="index.php?controller=frontend&action=remove_from_cart&id=<?php echo $id; ?>" class="btn btn-danger btn-sm">Xóa</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right"><strong>Tổng cộng giỏ hàng:</strong></td>
                        <td><strong><?php echo number_format($total_cart_amount); ?> VNĐ</strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
            <div class="text-right">
                <a href="index.php?controller=frontend&action=checkout" class="btn btn-success">Tiến hành thanh toán</a>
            </div>
        <?php else: ?>
            <p>Giỏ hàng của bạn đang trống.</p>
            <a href="index.php?controller=frontend&action=home" class="btn btn-primary">Tiếp tục mua sắm</a>
        <?php endif; ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/script.js"></script>
</body>
</html>