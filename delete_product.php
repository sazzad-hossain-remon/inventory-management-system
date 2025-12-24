<?php

include 'config/db_connect.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id > 0) {
    
    $sql_delete = "DELETE FROM products WHERE id = $product_id";

    if ($conn->query($sql_delete) === TRUE) {
        
        header("Location: view_products.php?delete_success=1");
        exit();
    } else {

        echo "Error deleting record: " . $conn->error;
    }
} else {
    
    header("Location: view_products.php");
    exit();
}

$conn->close();
?>