<?php
include 'connection.php';
session_start();

// Handle quantity update
if (isset($_POST['update_qty'])) {
    $index = $_POST['item_index'];
    $newQty = max(1, intval($_POST['quantity'])); // Minimum 1
    $_SESSION['cart'][$index]['qty'] = $newQty;
    header("Location: cart.php");
    exit;
}

// Handle delete
if (isset($_POST['delete_index'])) {
    $deleteIndex = $_POST['delete_index'];
    unset($_SESSION['cart'][$deleteIndex]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Cart - Blinkit Clone</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f6f6f6;
            margin: 0;
            padding: 0;
        }

        h1 {
            padding: 20px;
            background-color: white;
            border-bottom: 1px solid #ddd;
            margin: 0;
            font-size: 22px;
            font-weight: 600;
        }

        .cart-container {
            display: flex;
            max-width: 1200px;
            margin: 20px auto;
            gap: 20px;
        }

        .cart-items {
            flex: 3;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
        }

        .cart-item {
            display: flex;
            align-items: center;
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        .cart-item img {
            height: 80px;
            width: 80px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid #ddd;
        }

        .item-info {
            flex: 1;
            padding-left: 15px;
        }

        .item-info strong {
            font-size: 15px;
            font-weight: 500;
        }

        .item-info p {
            color: #666;
            font-size: 13px;
            margin: 4px 0;
        }

        .price {
            font-size: 16px;
            color: #0a8f08;
            font-weight: bold;
        }

        .actions {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 8px;
        }

        .delete-btn {
            background: none;
            border: none;
            color: #ff4d4f;
            font-size: 13px;
            cursor: pointer;
            padding: 0;
        }

        /* Quantity buttons */
        .qty-controls {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 6px;
            overflow: hidden;
        }
        .qty-controls button {
            background-color: #fff;
            border: none;
            width: 30px;
            height: 30px;
            font-size: 18px;
            cursor: pointer;
        }
        .qty-controls input {
            width: 40px;
            text-align: center;
            border: none;
            font-size: 14px;
        }

        /* Checkout Section */
        .checkout {
            flex: 1;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            height: fit-content;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        .checkout h2 {
            font-size: 16px;
            margin-bottom: 15px;
            font-weight: 500;
        }

        .checkout button {
            width: 100%;
            padding: 12px;
            background-color: #0a8f08;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        .checkout button:hover {
            background-color: #087307;
        }
    </style>
</head>
<body>
    <h1>My Cart</h1>

    <div class="cart-container">
        <!-- Cart Items -->
        <div class="cart-items">
            <?php
            $total = 0; 

            if (!empty($_SESSION['cart'])) {
                foreach ($_SESSION['cart'] as $index => $item) {
                    if (!isset($item['qty'])) {
                        $_SESSION['cart'][$index]['qty'] = 1; // Default qty 1
                    }
                    $subtotal = $item['price'] * $_SESSION['cart'][$index]['qty'];
                    $total += $subtotal;

                    echo "<div class='cart-item'>";
                    echo "<img src='../upload/" . $item['image'] . "' alt='Product Image'>";
                    echo "<div class='item-info'>";
                    echo "<strong>" . $item['name'] . "</strong>";
                    echo "<p>500g | In Stock</p>";
                    echo "<div class='price'>₹" . $subtotal . "</div>";
                    echo "</div>";

                    echo "<div class='actions'>";
                    echo "<form method='post' class='qty-controls'>";
                    echo "<input type='hidden' name='item_index' value='$index'>";
                    echo "<button type='submit' name='update_qty' value='1' onclick=\"this.form.quantity.value=parseInt(this.form.quantity.value)-1;\">-</button>";
                    echo "<input type='text' name='quantity' value='" . $_SESSION['cart'][$index]['qty'] . "'>";
                    echo "<button type='submit' name='update_qty' value='1' onclick=\"this.form.quantity.value=parseInt(this.form.quantity.value)+1;\">+</button>";
                    echo "</form>";

                    echo "<form method='post'>";
                    echo "<input type='hidden' name='delete_index' value='$index'>";
                    echo "<button class='delete-btn' type='submit'>Remove</button>";
                    echo "</form>";
                    echo "</div>";

                    echo "</div>";
                }
            } else {
                echo "<p>Your cart is empty.</p>";
            }
            ?>
        </div>

        <!-- Checkout -->
        <div class="checkout">
            <?php if (!empty($_SESSION['cart'])): ?>
                <h2>Subtotal (<?php echo count($_SESSION['cart']); ?> items): ₹<?php echo number_format($total, 2); ?></h2>
                <form method="post" action="place.php">
                    <button type="submit" name="go_to_checkout">Proceed to Checkout</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
