<?php
require("connection.php");

function image_upload($img) {
    $temp_loc = $img['tmp_name'];
    $new_name = random_int(11111, 99999) . $img['name'];
    $new_loc = UPLOAD_SRC . $new_name;

    if (!move_uploaded_file($temp_loc, $new_loc)) {
        header("location: index.php?alert=img_upload");
        exit;
    } else {
        return $new_name;
    }
}

function image_remove($img) {
    if (!unlink(UPLOAD_SRC . $img)) {
        header("location: index.php?alert=img_rem_fail");
        exit;
    }
}

/* ---------------------- ADD PRODUCT ---------------------- */
if (isset($_POST['addproducts'])) {
    foreach ($_POST as $key => $value) {
        $_POST[$key] = mysqli_real_escape_string($con, $value);
    }

    $imgpath = image_upload($_FILES['image']);

    // ✅ Added category column here
    $query = "INSERT INTO `products`(`name`, `category`, `price`, `description`, `image`)
              VALUES ('{$_POST['name']}', '{$_POST['category']}', '{$_POST['price']}', '{$_POST['desc']}', '$imgpath')";

    if (mysqli_query($con, $query)) {
        header("location:index.php?success=added");
    } else {
        header("location:index.php?alert=add_failed");
    }
}

/* ---------------------- REMOVE PRODUCT ---------------------- */
if (isset($_GET['rem']) && $_GET['rem'] > 0) {
    $query = "SELECT * FROM `products` WHERE `id` = '{$_GET['rem']}'";
    $result = mysqli_query($con, $query);
    $fetch = mysqli_fetch_assoc($result);

    image_remove($fetch['image']);

    $delete = "DELETE FROM `products` WHERE `id` = '{$_GET['rem']}'";
    if (mysqli_query($con, $delete)) {
        header("location:index.php?success=removed");
    } else {
        header("location:index.php?alert=remove_failed");
    }
}

/* ---------------------- EDIT PRODUCT ---------------------- */
if (isset($_POST['editproducts'])) {
    foreach ($_POST as $key => $value) {
        $_POST[$key] = mysqli_real_escape_string($con, $value);
    }

    // ✅ Include category in update query
    if (file_exists($_FILES['image']['tmp_name']) || is_uploaded_file($_FILES['image']['tmp_name'])) {
        // Remove old image
        $query = "SELECT * FROM `products` WHERE `id` = '{$_POST['editpid']}'";
        $result = mysqli_query($con, $query);
        $fetch = mysqli_fetch_assoc($result);
        image_remove($fetch['image']);

        $imgpath = image_upload($_FILES['image']);
        $update = "UPDATE `products` 
                   SET `name`='{$_POST['name']}', 
                       `category`='{$_POST['category']}',
                       `price`='{$_POST['price']}', 
                       `description`='{$_POST['desc']}', 
                       `image`='$imgpath' 
                   WHERE `id`='{$_POST['editpid']}'";
    } else {
        $update = "UPDATE `products` 
                   SET `name`='{$_POST['name']}', 
                       `category`='{$_POST['category']}',
                       `price`='{$_POST['price']}', 
                       `description`='{$_POST['desc']}' 
                   WHERE `id`='{$_POST['editpid']}'";
    }

    if (mysqli_query($con, $update)) {
        header("location:index.php?success=updated");
    } else {
        header("location:index.php?alert=update_failed");
    }
}
?>
