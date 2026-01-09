<?php
include "db.php";

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    mysqli_query($conn, "DELETE FROM menu_items WHERE id=$id");
}

header("Location: index.php");
?>
