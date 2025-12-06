<?php
session_start();
if (!isset($_SESSION["user"])) {
    header("location: login.php");
    exit;
}

require("connection.php");
$query = "SELECT * FROM `products`";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everything delivered in minutes | Blinkit</title>
    <link rel="shortcut icon" href="assets/faviconChange.ico" type="image/x-icon">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="media.css">
    <link rel="stylesheet" href="custo.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
          integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
<header>
    <div class="headerleft">
        <a href="">
            <div class="logo">
                <img src="../upload/logofor.png" width="200px" height="80" alt="Logo">
            </div>
        </a>
        <div class="headeraddress">
            <h3>Fresh groceries at your doorstep</h3>
            <p>Rajpur Road, Dehradun</p>
        </div>
    </div>

    <form class="searchbox" method="GET" action="category.php">
        <button><i class="fa-solid fa-magnifying-glass"></i></button>
        <input type="text" name="search" placeholder="Search for products...">
    </form>

    <div class="headerbtn">
        <a href="category.php"><button>Categories</button></a>
        <a href="logout.php"><button class="btn">Logout</button></a>
        <a href="cart.php"><button><i class="fa-solid fa-cart-shopping"></i> My Cart</button></a>
    </div>
</header>

<section class="bannersection">
    <img src="../upload/bann.png" height="400px" style="border-radius: 10px;" alt="Main Banner">
</section>

<section class="orderbanner">
    <div class="orderbanneritems"><img src="assets/pharmacy-WEB.avif" alt="Pharmacy"></div>
    <div class="orderbanneritems"><img src="assets/Pet-Care_WEB.avif" alt="Pet Care"></div>
    <div class="orderbanneritems"><img src="assets/babycare-WEB.avif" alt="Baby Care"></div>
</section>

<section class="categorysection">
    <?php
    // Example category icons (static)
    $categories = [
        "Slice-2_10.avif",
        "Slice-3_9.avif",
        "Slice-4_9.avif",
        "Slice-5_4.avif",
        "Slice-6_5.avif",
        "Slice-7_3.avif",
        "Slice-8_4.avif",
        "Slice-9_3.avif",
        "Slice-10.avif"
    ];
    foreach ($categories as $catImg): ?>
        <div class="categoryitems">
            <img src="assets/items/main/<?php echo $catImg; ?>" alt="Category">
        </div>
    <?php endforeach; ?>
</section>

<section class="productsection">
    <div class="headingrow">
        <h2>All Products</h2>
        <a href="category.php">See All</a>
    </div>

    <div class="productrow">
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <div class="productitems">
                <div class="productimg">
                    <img src="<?php echo FETCH_SRC . $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <p><img src="assets/15-mins.avif" width="15">10 Mins</p>
                </div>

                <div class="productcontent">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p><?php echo htmlspecialchars($row['description']); ?> (<?php echo htmlspecialchars($row['category']); ?>)</p>
                    <div class="btn-price-outer">
                        <b>₹<?php echo htmlspecialchars($row['price']); ?></b>
                        <form method="post" action="add.php">
                            <input type="hidden" name="product_id" value="<?php echo $row['id']; ?>">
                            <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($row['name']); ?>">
                            <input type="hidden" name="product_price" value="<?php echo $row['price']; ?>">
                            <input type="hidden" name="product_image" value="<?php echo $row['image']; ?>">
                            <button type="submit" name="add_to_cart">ADD</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<footer>
    <div class="footer-mid">
        <div class="footer-mid-row1">
            <div class="footer-mid-row1-left">
                <h3>Useful Links</h3>
                <div class="usefullinks">
                    <ul>
                        <li><a href="">About</a></li>
                        <li><a href="">Careers</a></li>
                        <li><a href="">Blog</a></li>
                        <li><a href="">Press</a></li>
                        <li><a href="">Lead</a></li>
                        <li><a href="">Value</a></li>
                    </ul>
                    <ul>
                        <li><a href="">Privacy</a></li>
                        <li><a href="">Terms</a></li>
                        <li><a href="">FAQs</a></li>
                        <li><a href="">Security</a></li>
                        <li><a href="">Mobile</a></li>
                        <li><a href="">Contract</a></li>
                    </ul>
                    <ul>
                        <li><a href="">Partner</a></li>
                        <li><a href="">Franchise</a></li>
                        <li><a href="">Seller</a></li>
                        <li><a href="">Warehouse</a></li>
                        <li><a href="">Deliver</a></li>
                        <li><a href="">Resources</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-mid-row1-right">
                <div class="Categoriesheadingrrow">
                    <h3>Categories</h3>
                    <a href="category.php">See All</a>
                </div>
                <div class="usefullinks">
                    <ul>
                        <li><a href="">Vegetables & Fruits</a></li>
                        <li><a href="">Cold Drinks & Juices</a></li>
                        <li><a href="">Bakery & Biscuits</a></li>
                        <li><a href="">Stationery Needs</a></li>
                        <li><a href="">Beauty & Cosmetics</a></li>
                        <li><a href="">Pet Care</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</footer>
</body>
</html>
