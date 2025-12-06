<?php
$con = mysqli_connect("localhost", "root", "", "crudss");
if (mysqli_connect_errno()) {
    die("Cannot connect to database: " . mysqli_connect_error());
}

define("UPLOAD_SRC", $_SERVER['DOCUMENT_ROOT'] . "/crudss/upload/");
define("FETCH_SRC", "http://127.0.0.1/crudss/upload/");
?>
