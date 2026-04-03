<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Cart - N&N Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="margin-top: 50px;">
        <h2 class="section-title">Your Shopping Cart</h2>
        
        <table border="1" width="100%" style="border-collapse: collapse; text-align: center; margin-bottom: 20px;">
            <tr style="background-color: #d4a373; color: white;">
                <th>Item Name</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>
            <?php
            $grand_total = 0;
            if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $item) {
                    $total = $item['price'] * $item['qty'];
                    $grand_total += $total;
                    echo "<tr>
                            <td>{$item['name']}</td>
                            <td>Rs. " . number_format($item['price'], 2) . "</td>
                            <td>{$item['qty']}</td>
                            <td>Rs. " . number_format($total, 2) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Your cart is empty!</td></tr>";
            }
            ?>
        </table>

        <h3>Grand Total: Rs. <?php echo number_format($grand_total, 2); ?></h3>
        
        <div style="margin-top: 20px;">
            <a href="index.php" class="btn-main">Continue Shopping</a>
            <?php if ($grand_total > 0): ?>
                <a href="confirm.php" class="btn-main" style="background-color: green;">Confirm Order</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>