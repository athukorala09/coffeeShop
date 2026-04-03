<?php 
session_start(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N&N Coffee Shop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="logo">N&N Coffee Shop</div>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="#gallery">Gallery</a>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="logout.php" style="color: #d4a373;">Logout (<?php echo $_SESSION['user_name']; ?>)</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>
    </div>
</nav>

<div class="cart-status" style="text-align: right; padding: 20px; position: sticky; top: 0; background: #fff; z-index: 1000; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
    <?php 
    $cart_count = 0;
    if(isset($_SESSION['cart'])) {
        foreach($_SESSION['cart'] as $item) {
            $cart_count += $item['qty']; // අයිතමවල මුළු එකතුව පෙන්වීමට
        }
    }
    ?>
    <span>Items in Cart: <b><?php echo $cart_count; ?></b></span>
    <a href="view_cart.php" class="btn-main" style="padding: 10px 20px; margin-left: 10px; text-decoration: none; background: #d4a373; color: white; border-radius: 5px;">View Cart & Order Now</a>
</div>

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to <br><span>N&N Coffee Shop</span></h1>
        <?php if(!isset($_SESSION['user_id'])): ?>
            <a href="register.php" class="btn-main" onclick="alert('Please Login or Register first!');">Get Started</a>
        <?php endif; ?>
    </div>
</section>

<div class="container">
    <h2 class="section-title">Our Coffee Menu</h2>
    <div class="menu-grid">
        <?php 
        $coffees = [
            ['name' => 'Cappuccino', 'price' => 890, 'img' => 'cap.webp'],
            ['name' => 'Latte', 'price' => 850, 'img' => 'late.webp'],
            ['name' => 'Espresso', 'price' => 700, 'img' => 'es.webp'],
            ['name' => 'Mocha', 'price' => 950, 'img' => 'mocha.jpg'],
            ['name' => 'Americano', 'price' => 650, 'img' => 'america.webp'],
            ['name' => 'Macchiato', 'price' => 800, 'img' => 'mocha.jpg'],
            ['name' => 'Flat White', 'price' => 870, 'img' => 'flat.webp'],
            ['name' => 'Affogato', 'price' => 990, 'img' => 'af.webp'],
            ['name' => 'Iced Coffee', 'price' => 550, 'img' => 'icedcofee.jpeg'],
            ['name' => 'Cold Brew', 'price' => 750, 'img' => 'cold.webp']
        ];
        foreach($coffees as $item): ?>
        <div class="item-card">
            <img src="<?php echo $item['img']; ?>" alt="Coffee">
            <div class="card-info">
                <h3><?php echo $item['name']; ?></h3>
                <p>Rs. <?php echo number_format($item['price'], 2); ?></p>
                
                <form action="cart_handler.php" method="POST">
                    <input type="hidden" name="item_name" value="<?php echo $item['name']; ?>">
                    <input type="hidden" name="item_price" value="<?php echo $item['price']; ?>">
                    <div style="margin-bottom: 10px;">
                        <label>Qty: </label>
                        <input type="number" name="qty" value="1" min="1" style="width: 50px; padding: 5px;">
                    </div>
                    <div class="price-btn">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <button type="submit" name="add_to_cart" class="btn-cart">Add to Cart</button>
                        <?php else: ?>
                            <button type="button" class="btn-cart" onclick="alert('Please Login or Register first!'); window.location.href='login.php';">Add to Cart</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <h2 class="section-title">Sweets Menu</h2>
    <div class="menu-grid">
        <?php 
        $sweets = [
            ['name' => 'Chocolate Croissant', 'price' => 450, 'img' => 'choco.webp'],
            ['name' => 'Red Velvet Muffin', 'price' => 350, 'img' => 'red.webp'],
            ['name' => 'Cinnamon Roll', 'price' => 400, 'img' => 'cinemen.webp'],
            ['name' => 'Lemon Tart', 'price' => 500, 'img' => 'lemon.jpg'],
            ['name' => 'Blueberry Cake', 'price' => 600, 'img' => 'blue.jpg'],
            ['name' => 'Cheese Cake', 'price' => 750, 'img' => 'cheese.webp'],
            ['name' => 'Eclair', 'price' => 150, 'img' => 'ec.webp'],
            ['name' => 'Doughnut', 'price' => 120, 'img' => 'do.webp'],
            ['name' => 'Brownie', 'price' => 250, 'img' => 'b.webp'],
            ['name' => 'Cookies', 'price' => 100, 'img' => 'cookies.webp']
        ];
        foreach($sweets as $item): ?>
        <div class="item-card">
            <img src="<?php echo $item['img']; ?>" alt="Sweet">
            <div class="card-info">
                <h3><?php echo $item['name']; ?></h3>
                <p>Rs. <?php echo number_format($item['price'], 2); ?></p>
                
                <form action="cart_handler.php" method="POST">
                    <input type="hidden" name="item_name" value="<?php echo $item['name']; ?>">
                    <input type="hidden" name="item_price" value="<?php echo $item['price']; ?>">
                    <div style="margin-bottom: 10px;">
                        <label>Qty: </label>
                        <input type="number" name="qty" value="1" min="1" style="width: 50px; padding: 5px;">
                    </div>
                    <div class="price-btn">
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <button type="submit" name="add_to_cart" class="btn-cart">Add to Cart</button>
                        <?php else: ?>
                            <button type="button" class="btn-cart" onclick="alert('Please Login or Register first!'); window.location.href='login.php';">Add to Cart</button>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<section id="gallery" class="container">
    <h2 class="section-title">Gallery</h2>
    <div class="gallery-grid">
        <div class="gallery-item"><img src="art.webp"><span>Coffee Art</span></div>
        <div class="gallery-item"><img src="into.webp"><span>Interior</span></div>
        <div class="gallery-item"><img src="relaxing.jpg"><span>Relaxing</span></div>
        <div class="gallery-item"><img src="de.webp"><span>Desserts</span></div>
    </div>
</section>

<footer>
    <p>&copy; 2024 N&N Coffee Shop. Contact: 011 234 5678 | Colombo, Sri Lanka</p>
</footer>

</body>
</html>