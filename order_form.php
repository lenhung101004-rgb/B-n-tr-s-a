<?php
session_start();
require './database/connect.php';

// Lấy danh sách sản phẩm
$sql = "SELECT p.*, c.cate_name FROM product p 
        INNER JOIN category c ON p.cate_id = c.cate_id 
        ORDER BY c.cate_id, p.item_id";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng - Milk Tea Store</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/order_form.css">
</head>
<body>
    <table width="100%" cellpadding="10" cellspacing="0" style="max-width: 1200px; margin: 0 auto; background-color: #fff;">
        <tr>
            <td>
                <a href="index.php">← Quay lại trang chủ</a>
            </td>
        </tr>
        <tr>
            <td style="text-align: center;">
                <h1>🛒 Đặt hàng trực tuyến</h1>
            </td>
        </tr>
        <tr>
            <td style="background-color: #e8f5e9; padding: 15px; border-radius: 5px;">
                <strong>💳 Phương thức thanh toán:</strong> Thanh toán khi nhận hàng (COD)<br>
                <strong>✓</strong> Miễn phí giao hàng trong nội thành
            </td>
        </tr>
        <tr>
            <td>
        
        <!-- Form gửi đến Formspree -->
        <form action="https://formspree.io/f/mjgbgble" method="POST">
		<input type="hidden" name="_next" value="https://duong-dan-cua-ban.com/order_success_simple.html">
            <h2>📋 Thông tin khách hàng</h2>
            
            <label>Họ và tên <span class="required">*</span></label>
            <input type="text" name="customer_name" required placeholder="Nhập họ và tên của bạn">
            
            <label>Số điện thoại <span class="required">*</span></label>
            <input type="tel" name="customer_phone" required placeholder="Nhập số điện thoại">
            
            <label>Địa chỉ giao hàng <span class="required">*</span></label>
            <textarea name="customer_address" required placeholder="Nhập địa chỉ chi tiết để giao hàng"></textarea>
            
            <h2>📦 Chọn sản phẩm</h2>
            <p>Chọn các sản phẩm bạn muốn đặt mua:</p>
            
            <table>
                <thead>
                    <tr>
                        <th>Chọn</th>
                        <th>Hình ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Danh mục</th>
                        <th>Giá</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $current_category = '';
                    while ($row = mysqli_fetch_assoc($result)): 
                        if ($current_category != $row['cate_name']) {
                            $current_category = $row['cate_name'];
                        }
                    ?>
                    <tr>
                        <td>
                            <input type="checkbox" 
                                   name="products[]" 
                                   value="<?php echo htmlspecialchars($row['item_name']) . ' - ' . number_format($row['item_price']) . ' đ'; ?>"
                                   id="product_<?php echo $row['item_id']; ?>">
                        </td>
                        <td>
                            <img src="<?php echo htmlspecialchars($row['item_image']); ?>" 
                                 alt="<?php echo htmlspecialchars($row['item_name']); ?>" 
                                 class="product-img">
                        </td>
                        <td>
                            <label for="product_<?php echo $row['item_id']; ?>" style="cursor:pointer;">
                                <?php echo htmlspecialchars($row['item_name']); ?>
                            </label>
                        </td>
                        <td><?php echo htmlspecialchars($row['cate_name']); ?></td>
                        <td class="price"><?php echo number_format($row['item_price']); ?> đ</td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            
            <label>Ghi chú thêm (tùy chọn)</label>
            <textarea name="note" placeholder="Ghi chú về đơn hàng, số lượng sản phẩm, yêu cầu đặc biệt..."></textarea>
            
            <input type="hidden" name="_subject" value="Đơn hàng mới từ Milk Tea Store">
            <input type="hidden" name="_next" value="<?php echo 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/order_success_simple.php'; ?>">
            
            <button type="submit">✓ Gửi đơn hàng</button>
        </form>
            </td>
        </tr>
    </table>
</body>
</html>
