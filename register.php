<?php
include 'db.php';

if(isset($_POST['register'])){
    // SQL Injection වලින් ආරක්ෂා වීමට
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
    
    if(mysqli_query($conn, $query)){
        echo "<script>alert('Registration Success!'); window.location='login.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Coffee Shop</title>
    <style>
        /* Coffee Theme CSS */
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: #fdf5e6; 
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
            margin-bottom: 5px;
            font-size: 28px;
        }

        .auth-form p.subtitle {
            color: #8d6e63;
            font-size: 14px;
            margin-bottom: 25px;
        }

        /* Inputs */
        .auth-form input {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 1px solid #d7ccc8;
            border-radius: 8px;
            box-sizing: border-box;
            font-size: 15px;
            outline: none;
            transition: 0.3s;
        }

        .auth-form input:focus {
            border-color: #6f4e37;
            box-shadow: 0 0 5px rgba(111, 78, 55, 0.3);
        }

        /* Sign Up Button */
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
            margin-top: 10px;
        }

        .auth-form button:hover {
            background: #5d4037;
            transform: translateY(-2px);
        }

        /* Footer Link */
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

        .footer-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <form method="POST" class="auth-form">
        <h2>☕ Register</h2>
        <p class="subtitle">Be a part of our coffee community!</p>

        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="password" name="password" placeholder="Password" required>
        
        <button type="submit" name="register">Sign Up</button>

        <div class="footer-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </form>

</body>
</html>