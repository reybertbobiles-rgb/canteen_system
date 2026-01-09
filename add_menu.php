<?php
include "db.php";

$name = $_POST['name'];
$category = $_POST['category'];
$price = $_POST['price'];

mysqli_query($conn, "INSERT INTO menu_items (name, category, price) VALUES ('$name', '$category', '$price')");

header("Location: index.php");
?>
