<?php
session_start();
include 'db.php';

$error_message = ""; // වැරදි ලොගින් එකක් ආවොත් පෙන්වන්න

if(isset($_POST['login'])){
    // SQL Injection වලින් ආරක්ෂා වීමට mysqli_real_escape_string පාවිච්චි කිරීම හොඳයි
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = $_POST['password'];
    
    $res = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);
    
    if($user && password_verify($pass, $user['password'])){
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        header("Location: index.php");
        exit();
    } else { 
        $error_message = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coffee Shop Login</title>
    <style>
        /* CSS ආරම්භය */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: #fdf5e6; /* Cream color */
            background-image: linear-gradient(135deg, #6f4e37 0%, #3c2a21 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .auth-form {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
            width: 100%;
            max-width: 380px;
            text-align: center;
            border-top: 6px solid #6f4e37;
        }

        .auth-form h2 {
            color: #3c2a21;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .auth-form p.subtitle {
            color: #8d6e63;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* Input Fields */
        .auth-form input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border: 1px solid #d7ccc8;
            border-radius: 8px;
            box-sizing: border-box; /* padding නිසා form එකෙන් එලියට යාම වැලැක්වීමට */
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        .auth-form input:focus {
            border-color: #6f4e37;
            box-shadow: 0 0 5px rgba(111, 78, 55, 0.3);
        }

        /* Button */
        .auth-form button {
            width: 100%;
            padding: 12px;
            background: #6f4e37;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }

        .auth-form button:hover {
            background: #5d4037;
            transform: translateY(-2px);
        }

        /* Error Alert Style */
        .error-box {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .footer-link {
            margin-top: 20px;
            font-size: 14px;
            color: #5d4037;
        }

        .footer-link a {
            color: #6f4e37;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <form method="POST" class="auth-form">
        <h2>☕ Login</h2>
        <p class="subtitle">Fresh coffee is just a login away!</p>

        <?php if($error_message != ""): ?>
            <div class="error-box"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        
        <button type="submit" name="login">Login</button>

        <div class="footer-link">
            Don't have an account? <a href="register.php">Register</a>
        </div>
    </form>

</body>
</html>