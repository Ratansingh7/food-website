<?php 
session_start();
include 'connection.php';  

// If cart is empty
if (empty($_SESSION['cart'])) {
    echo "<script>alert('Your cart is empty!'); window.location.href='cart.php';</script>";
    exit();
}

// If form submitted
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['place_order'])) {

    $name   = mysqli_real_escape_string($con, $_POST['name']);
    $email  = mysqli_real_escape_string($con, $_POST['email']);
    $phone  = mysqli_real_escape_string($con, $_POST['phone']);

    foreach ($_SESSION['cart'] as $item) {
        $product_id   = $item['id'];
        $quantity     = 1; 
        $total_price  = $item['price'] * $quantity;

        $query = "INSERT INTO orders 
                  (customer_name, customer_email, product_id, quantity, total_price, customer_phone)
                  VALUES ('$name', '$email', '$product_id', '$quantity', '$total_price', '$phone')";

        if (!mysqli_query($con, $query)) {
            die("Database error: " . mysqli_error($con));
        }
    }

    unset($_SESSION['cart']);
    echo "<script>alert('Order placed successfully!'); window.location.href='index.php';</script>";
    exit();
}
?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Your Order</title>
    <style>
        /* ---------- Reset ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f6f7f9;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* ---------- Form Card ---------- */
        .form-container {
            background: #ffffff;
            width: 420px;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0px 8px 25px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.6s ease;
        }

        /* ---------- Header ---------- */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 26px;
            font-weight: 700;
            color: #00b341; /* Fresh green tone */
        }

        .header p {
            color: #777;
            font-size: 14px;
        }

        /* ---------- Form Elements ---------- */
        input {
            width: 100%;
            padding: 12px 14px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        input:focus {
            border-color: #00b341;
            box-shadow: 0 0 6px rgba(0, 179, 65, 0.3);
            outline: none;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background-color: #00b341;
            color: #fff;
            font-weight: 600;
            font-size: 16px;
            margin-top: 10px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s;
        }

        button:hover {
            background-color: #00992e;
            transform: translateY(-2px);
        }

        /* ---------- Footer Note ---------- */
        .note {
            text-align: center;
            color: #666;
            font-size: 13px;
            margin-top: 15px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 480px) {
            .form-container {
                width: 90%;
                padding: 30px;
            }
        }
    </style>
</head>
<body>

    <div class="form-container">
        <div class="header">
          
            <p>Enter your details to confirm your order</p>
        </div>

        <form method="post" action="">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <button type="submit" name="place_order">Place Order</button>
        </form>

        <p class="note">We’ll contact you soon with your order details.</p>
    </div>

</body>
</html>
