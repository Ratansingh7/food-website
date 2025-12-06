<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("location: login.php");
    exit;
}

require("connection.php");

// Fetch distinct categories for dropdown
$cat_query = "SELECT DISTINCT category FROM products ORDER BY category";
$cat_result = mysqli_query($con, $cat_query);

// Handle category filter and search
$selected_category = isset($_GET['category']) ? mysqli_real_escape_string($con, $_GET['category']) : '';
$search_term = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';

$query = "SELECT * FROM products WHERE 1";

if ($selected_category) {
    $query .= " AND category = '$selected_category'";
}
if ($search_term) {
    $query .= " AND name LIKE '%$search_term%'";
}

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop by Category | Blinkit Stationery</title>
    <link rel="shortcut icon" href="assets/faviconChange.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="media.css">
    <link rel="stylesheet" href="custo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        .category-page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 30px auto;
            padding: 0 10%;
        }
        .category-page-header h2 {
            font-size: 28px;
            color: #333;
        }
        .category-filter select {
            padding: 8px 12px;
            border-radius: 5px;
            border: 1px solid #ccc;
            outline: none;
        }
        .product-grid {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 25px;
            padding: 20px 10%;
        }
        .product-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 220px;
            padding: 10px;
            text-align: center;
            transition: all 0.3s;
        }
        .product-card:hover {
            transform: scale(1.03);
        }
        .product-card img {
            height: 150px;
            width: auto;
            margin-bottom: 10px;
            border-radius: 8px;
        }
        .product-card h4 {
            font-size: 18px;
            margin: 10px 0 5px;
            color: #222;
        }
        .product-card p {
            font-size: 14px;
            color: #555;
        }
        .product-card b {
            display: block;
            margin: 10px 0;
            font-size: 16px;
            color: #000;
        }
        .product-card button {
            background-color: #35af3b;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 7px 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        .product-card button:hover {
            background-color: #2b8e30;
        }
    </style>
</head>

<body>
<header>
    <div class="headerleft">
        <a href="index.php">
            <div class="logo">
                <img src="../upload/logofor.png" width="200px" height="80" alt="Logo">
            </div>
        </a>
        <div class="headeraddress">
            <h3>Fresh groceries at your doorstep</h3>
            <p>Rajpur Road, Dehradun</p>
        </div>
    </div>
    <form class="searchbox" method="get" action="category.php">
        <button><i class="fa-solid fa-magnifying-glass"></i></button>
        <input type="text" name="search" placeholder="Search products..." 
               value="<?php echo htmlspecialchars($search_term); ?>">
    </form>
    <div class="headerbtn">
        <a href="category.php"><button>Categories</button></a>
        <a href="logout.php"><button class="btn">Logout</button></a>
        <a href="cart.php"><button><i class="fa-solid fa-cart-shopping"></i> My Cart</button></a>
    </div>
</header>

<section class="category-page-header">
    <h2>Shop by Category</h2>
    <div class="category-filter">
        <form method="get" action="category.php">
            <select name="category" onchange="this.form.submit()">
                <option value="all">All Categories</option>
                <?php
                mysqli_data_seek($cat_result, 0);
                while ($cat = mysqli_fetch_assoc($cat_result)) {
                    $selected = ($selected_category === $cat['category']) ? 'selected' : '';
                    echo "<option value='{$cat['category']}' $selected>{$cat['category']}</option>";
                }
                ?>
            </select>
        </form>
    </div>
</section>

<section class="product-grid">
    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="product-card">
                <img src="<?php echo FETCH_SRC . $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                <h4><?php echo htmlspecialchars($row['name']); ?></h4>
                <p><?php echo htmlspecialchars($row['description']); ?></p>
                <b>₹<?php echo htmlspecialchars($row['price']); ?></b>
                <form method="post" action="add.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>">
                    <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                    <input type="hidden" name="product_image" value="<?php echo htmlspecialchars($row['image']); ?>">
                    <button type="submit" name="add_to_cart">ADD</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align:center; width:100%; color:#888;">No products found in this category.</p>
    <?php endif; ?>
</section>

<footer>
    <div class="footer-mid">
        <div class="footer-mid-row1">
            <div class="footer-mid-row1-left">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="cart.php">My Cart</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
            <div class="footer-mid-row1-right">
                <h3>Categories</h3>
                <ul>
                    <?php
                    mysqli_data_seek($cat_result, 0);
                    while ($cat = mysqli_fetch_assoc($cat_result)) {
                        echo "<li><a href='category.php?category=" . urlencode($cat['category']) . "'>{$cat['category']}</a></li>";
                    }
                    ?>
                </ul>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
