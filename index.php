<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Canteen Menu Ordering System</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<h1>Canteen Menu Ordering System</h1>

<h2>Add Menu Item</h2>
<form action="add_menu.php" method="POST" onsubmit="return validateMenuForm()">
    <input type="text" name="name" placeholder="Item Name">
    <input type="text" name="category" placeholder="Category (Food/Drink)">
    <input type="number" step="0.01" name="price" placeholder="Price">
    <button type="submit">Add Menu</button>
</form>

<h2>Menu Items</h2>
<table>
    <tr>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Action</th>
    </tr>
    <?php
    $menu = mysqli_query($conn, "SELECT * FROM menu_items");
    while($row = mysqli_fetch_assoc($menu)){
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['category']}</td>
                <td>{$row['price']}</td>
                <td><a href='delete_menu.php?id={$row['id']}' onclick=\"return confirm('Delete this item?');\">Delete</a></td>
              </tr>";
    }
    ?>
</table>

<h2>Place Order</h2>
<form action="place_order.php" method="POST" onsubmit="return validateOrderForm()">
    <input type="text" name="customer_name" placeholder="Customer Name">
    <select name="menu_item_id">
        <option value="">Select Menu Item</option>
        <?php
        $menu = mysqli_query($conn, "SELECT * FROM menu_items");
        while($row = mysqli_fetch_assoc($menu)){
            echo "<option value='{$row['id']}'>{$row['name']} - {$row['price']}</option>";
        }
        ?>
    </select>
    <input type="number" name="quantity" placeholder="Quantity" min="1">
    <button type="submit">Place Order</button>
</form>

<h2>Orders</h2>
<table>
    <tr>
        <th>Customer</th>
        <th>Item</th>
        <th>Quantity</th>
        <th>Total Price</th>
        <th>Order Date</th>
    </tr>
    <?php
    $orders = mysqli_query($conn, "
        SELECT o.customer_name, i.name, oi.quantity, (oi.quantity*i.price) AS total, o.order_date 
        FROM order_items oi 
        JOIN orders o ON oi.order_id=o.id
        JOIN menu_items i ON oi.menu_item_id=i.id
        ORDER BY o.id DESC
    ");
    while($row = mysqli_fetch_assoc($orders)){
        echo "<tr>
                <td>{$row['customer_name']}</td>
                <td>{$row['name']}</td>
                <td>{$row['quantity']}</td>
                <td>{$row['total']}</td>
                <td>{$row['order_date']}</td>
              </tr>";
    }
    ?>
</table>

</body>
</html>
