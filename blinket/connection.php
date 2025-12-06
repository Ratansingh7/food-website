<?php

$con=mysqli_connect("localhost","root","","crudss");
if(mysqli_connect_errno()){
    die("connot connect to database".mysqli_connect_errno());
}
define("UPLOAD_SRC",$_SERVER['DOCUMENT_ROOT']."/crud/upload/");
define("FETCH_SRC","http://127.0.0.1/crud/upload/")
?>