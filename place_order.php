<?php
include "db.php";

$customer_name = $_POST['customer_name'];
$menu_item_id = $_POST['menu_item_id'];
$quantity = $_POST['quantity'];
$order_date = date('Y-m-d');

// Insert order
mysqli_query($conn, "INSERT INTO orders (customer_name, order_date) VALUES ('$customer_name', '$order_date')");
$order_id = mysqli_insert_id($conn);

// Insert order item
mysqli_query($conn, "INSERT INTO order_items (order_id, menu_item_id, quantity) VALUES ('$order_id', '$menu_item_id', '$quantity')");

header("Location: index.php");
?>
