<?php
session_start();
include 'db.php';

// පරිශීලකයා ලොගින් වී නැතිනම් login පිටුවට යොමු කරයි
if(!isset($_SESSION['user_id'])){ 
    header("Location: login.php"); 
    exit();
}

// Cart එක හිස් නම් ආපසු හරවා යවයි
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location: index.php");
    exit();
}

// Cart එකේ ඇති මුළු එකතුව සහ අයිතම නාමයන් සකසා ගැනීම
$grand_total = 0;
$all_items_string = "";

foreach ($_SESSION['cart'] as $item) {
    $total = $item['price'] * $item['qty'];
    $grand_total += $total;
    // අයිතම ලැයිස්තුවක් ලෙස සකසා ගැනීම (උදා: Cappuccino (2), Latte (1))
    $all_items_string .= $item['name'] . " (" . $item['qty'] . "), ";
}
$all_items_string = rtrim($all_items_string, ", "); // අවසාන කොමාව ඉවත් කිරීමට

if(isset($_POST['confirm'])){
    $uid = $_SESSION['user_id'];
    $addr = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $final_items = mysqli_real_escape_string($conn, $_POST['all_items']);
    $final_total = $_POST['total_amount'];

    // Database එකට දත්ත ඇතුළත් කිරීම
    $sql = "INSERT INTO orders (user_id, item_name, total_amount, address, phone) 
            VALUES ('$uid', '$final_items', '$final_total', '$addr', '$phone')";
    
    if(mysqli_query($conn, $sql)){
        // Order එක සාර්ථක නම් Cart එක හිස් කරයි
        unset($_SESSION['cart']);
        echo "<script>alert('Order Placed Successfully! Total: Rs. " . number_format($final_total, 2) . "'); window.location='index.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Order - N&N Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="logo">N&N Coffee Shop</div>
    <div class="nav-links">
        <a href="view_cart.php">Back to Cart</a>
    </div>
</nav>

<div class="container">
    <form method="POST" class="auth-form" style="max-width: 600px; margin: 40px auto; padding: 30px; border: 1px solid #ddd; border-radius: 10px; background: #fff; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
        <h2 style="text-align: center; color: #4b2e2a;">Confirm Your Order</h2>
        <hr><br>

        <div style="background: #fdfaf7; padding: 20px; border-radius: 8px; margin-bottom: 20px; border-left: 5px solid #d4a373;">
            <h4>Order Summary:</h4>
            <ul style="list-style: none; padding: 0;">
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <li style="margin-bottom: 5px;">
                        • <?php echo $item['name']; ?> x <?php echo $item['qty']; ?> 
                        <span style="float: right;">Rs. <?php echo number_format($item['price'] * $item['qty'], 2); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <hr>
            <h3 style="color: #d4a373; margin-top: 10px;">
                Grand Total: <span style="float: right;">Rs. <?php echo number_format($grand_total, 2); ?></span>
            </h3>
        </div>

        <input type="hidden" name="all_items" value="<?php echo $all_items_string; ?>">
        <input type="hidden" name="total_amount" value="<?php echo $grand_total; ?>">

        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Delivery Address:</label>
        <textarea name="address" placeholder="House No, Street Name, City" required style="width: 100%; height: 80px; margin-bottom: 15px; padding: 10px; border: 1px solid #ccc; border-radius: 5px;"></textarea>
        
        <label style="display: block; margin-bottom: 5px; font-weight: bold;">Phone Number:</label>
        <input type="text" name="phone" placeholder="07XXXXXXXX" required style="width: 100%; padding: 10px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 5px;">

        <button type="submit" name="confirm" class="btn-main" style="width: 100%; border: none; cursor: pointer; padding: 15px; font-size: 16px; background: #4b2e2a; color: white; border-radius: 5px;">Place Order Now</button>
    </form>
</div>

</body>
</html>