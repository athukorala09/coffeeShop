<?php
session_start();

if (isset($_POST['add_to_cart'])) {
    $item_name = $_POST['item_name'];
    $item_price = $_POST['item_price'];
    $qty = $_POST['qty'];

    // Cart එක දැනටමත් නැත්නම් අලුත් array එකක් සාදන්න
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // එකම අයිතමය නැවත එකතු කරන්නේ නම් ප්‍රමාණය (qty) පමණක් වැඩි කිරීම
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] == $item_name) {
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }

    // අලුත් අයිතමයක් නම් Cart එකට එකතු කිරීම
    if (!$found) {
        $_SESSION['cart'][] = [
            'name' => $item_name,
            'price' => $item_price,
            'qty' => $qty
        ];
    }

    header("Location: index.php?status=success");
    exit();
}
?>
