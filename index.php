<?php
require("connection.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Product Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body class="bg-light">

<!-- ===== Header ===== -->
<div class="container bg-primary text-light p-3 rounded my-4">
  <div class="d-flex align-items-center justify-content-between px-3">
    <h1>
      <a href="index.php" class="text-white text-decoration-none">
        <i class="bi bi-bar-chart-fill"></i> Admin Panel
      </a>
    </h1>

    <div class="d-flex">
      <div class="input-group me-3">
        <input type="text" id="searchInput" class="form-control rounded-start-pill" placeholder="Search by product name...">
        <button class="btn btn-light rounded-end-pill text-primary" onclick="searchProduct()">Search</button>
      </div>

      <button type="button" class="btn text-white" style="background-color: #35af3b;" data-bs-toggle="modal" data-bs-target="#addproducts">
        <i class="bi bi-plus-lg"></i> Add Product
      </button>
    </div>
  </div>
</div>

<!-- ===== Alerts ===== -->
<?php
if (isset($_GET['alert'])) {
  $alerts = [
    'img_upload' => 'Image upload failed!',
    'img_rem_fail' => 'Image remove failed!',
    'add_failed' => 'Cannot add product!',
    'remove_failed' => 'Cannot remove product!',
    'update_failed' => 'Cannot update product!'
  ];
  $msg = $alerts[$_GET['alert']] ?? '';
  echo "<div class='container alert alert-danger alert-dismissible fade show text-center'>
          <strong>$msg</strong>
          <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
} elseif (isset($_GET['success'])) {
  $success = [
    'updated' => 'Product updated successfully!',
    'added' => 'Product added successfully!',
    'removed' => 'Product removed successfully!'
  ];
  $msg = $success[$_GET['success']] ?? '';
  echo "<div class='container alert alert-success alert-dismissible fade show text-center'>
          <strong>$msg</strong>
          <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>";
}
?>

<!-- ===== Product List ===== -->
<div class="container mt-4 p-0">

  <div class="mb-3 d-flex justify-content-between align-items-center">
    <h4 class="text-primary">Product List</h4>
    <select id="categoryFilter" class="form-select w-auto" onchange="filterByCategory()">
      <option value="">All Categories</option>
      <?php
      $cat_query = "SELECT DISTINCT category FROM products ORDER BY category";
      $cat_result = mysqli_query($con, $cat_query);
      while ($cat = mysqli_fetch_assoc($cat_result)) {
        echo "<option value='{$cat['category']}'>{$cat['category']}</option>";
      }
      ?>
    </select>
  </div>

  <table class="table table-hover text-center align-middle shadow-sm">
    <thead class="bg-primary text-light">
      <tr>
        <th width="5%">SR.No</th>
        <th width="15%">Image</th>
        <th width="15%">Name</th>
        <th width="10%">Category</th>
        <th width="10%">Price</th>
        <th width="30%">Description</th>
        <th width="15%">Action</th>
      </tr>
    </thead>
    <tbody class="bg-white">
      <?php
      $query = "SELECT * FROM `products` ORDER BY id DESC";
      $result = mysqli_query($con, $query);
      $i = 1;
      $fetch_src = FETCH_SRC;

      while ($fetch = mysqli_fetch_assoc($result)) {
        $imgPath = $fetch_src . $fetch['image'];
        $name = htmlspecialchars($fetch['name']);
        $category = htmlspecialchars($fetch['category']);
        $price = htmlspecialchars($fetch['price']);
        $desc = htmlspecialchars($fetch['description']);

        echo <<<product
          <tr>
            <th scope="row">$i</th>
            <td><img src="$imgPath" onerror="this.src='https://via.placeholder.com/100';" width="100px" class="rounded"></td>
            <td>$name</td>
            <td>$category</td>
            <td><i class="bi bi-currency-rupee"></i>$price</td>
            <td>$desc</td>
            <td>
              <a href="?edit=$fetch[id]" class="btn btn-warning me-2"><i class="bi bi-pencil-square"></i></a>
              <button onclick="confirm_rem($fetch[id])" class="btn btn-danger"><i class="bi bi-trash"></i></button>
            </td>
          </tr>
        product;
        $i++;
      }
      ?>
    </tbody>
  </table>
</div>

<!-- ===== Add Product Modal ===== -->
<div class="modal fade" id="addproducts" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog">
    <form action="crud.php" method="POST" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Add Product</h5>
        </div>
        <div class="modal-body">
          <div class="input-group mb-3">
            <span class="input-group-text">Name</span>
            <input type="text" class="form-control" name="name" required>
          </div>
          <div class="input-group mb-3">
            <span class="input-group-text">Category</span>
            <input type="text" class="form-control" name="category" required>
          </div>
          <div class="input-group mb-3">
            <span class="input-group-text">Price</span>
            <input type="number" class="form-control" name="price" required>
          </div>
          <div class="input-group mb-3">
            <span class="input-group-text">Description</span>
            <textarea class="form-control" name="desc" required></textarea>
          </div>
          <div class="input-group mb-3">
            <label class="input-group-text">Image</label>
            <input type="file" class="form-control" name="image" accept=".png,.jpg,.jpeg,.webp" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success" name="addproducts">Add</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ===== Edit Product Modal ===== -->
<div class="modal fade" id="editproducts" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
  <div class="modal-dialog">
    <form action="crud.php" method="POST" enctype="multipart/form-data">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Product</h5>
        </div>
        <div class="modal-body">
          <div class="input-group mb-3">
            <span class="input-group-text">Name</span>
            <input type="text" class="form-control" name="name" id="editname" required>
          </div>
          <div class="input-group mb-3">
            <span class="input-group-text">Category</span>
            <input type="text" class="form-control" name="category" id="editcategory" required>
          </div>
          <div class="input-group mb-3">
            <span class="input-group-text">Price</span>
            <input type="number" class="form-control" name="price" id="editprice" required>
          </div>
          <div class="input-group mb-3">
            <span class="input-group-text">Description</span>
            <textarea class="form-control" name="desc" id="editdesc" required></textarea>
          </div>
          <img src="" id="editimg" width="100%" class="mb-3 rounded border"><br>
          <div class="input-group mb-3">
            <label class="input-group-text">Image</label>
            <input type="file" class="form-control" name="image" accept=".png,.jpg,.jpeg,.webp">
          </div>
          <input type="hidden" name="editpid" id="editpid">
        </div>
        <div class="modal-footer">
          <button type="reset" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success" name="editproducts">Save</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ===== Edit Modal Fill Script ===== -->
<?php
if (isset($_GET['edit']) && $_GET['edit'] > 0) {
  $query = "SELECT * FROM `products` WHERE `id`='{$_GET['edit']}'";
  $result = mysqli_query($con, $query);
  $fetch = mysqli_fetch_assoc($result);
  $img = FETCH_SRC . $fetch['image'];

  echo "
  <script>
    var editproducts = new bootstrap.Modal(document.getElementById('editproducts'));
    document.getElementById('editname').value = `$fetch[name]`;
    document.getElementById('editcategory').value = `$fetch[category]`;
    document.getElementById('editprice').value = `$fetch[price]`;
    document.getElementById('editdesc').value = `$fetch[description]`;
    document.getElementById('editimg').src = `$img`;
    document.getElementById('editpid').value = `{$_GET['edit']}`;
    editproducts.show();
  </script>";
}
?>

<!-- ===== JS ===== -->
<script>
function confirm_rem(id) {
  if (confirm("Are you sure you want to delete this item?")) {
    window.location.href = "crud.php?rem=" + id;
  }
}

function searchProduct() {
  let input = document.getElementById("searchInput").value.toLowerCase();
  let rows = document.querySelectorAll("tbody tr");

  rows.forEach(row => {
    let name = row.children[2]?.innerText.toLowerCase() || "";
    row.style.display = name.includes(input) ? "" : "none";
  });
}

function filterByCategory() {
  let filter = document.getElementById("categoryFilter").value.toLowerCase();
  let rows = document.querySelectorAll("tbody tr");

  rows.forEach(row => {
    let category = row.children[3]?.innerText.toLowerCase() || "";
    row.style.display = filter === "" || category === filter ? "" : "none";
  });
}
</script>

</body>
</html>
