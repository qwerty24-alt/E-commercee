<?php
include "db.php";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $product_name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $price = floatval($_POST['product_price']);  // Ensure it's a number
    $total_order = intval($_POST['total_order']);  // Quantity to deduct
    $customer_name = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $total_amount = floatval($_POST['total_amount']);

    // Fetch current stock
    $sql_stock = "SELECT product_stocks FROM products WHERE product_id='$product_id'";
    $result_stock = mysqli_query($conn, $sql_stock);
    $row_stock = mysqli_fetch_assoc($result_stock);
    $current_stock = $row_stock['product_stocks'];


   if ($total_order > $current_stock) {
      echo  $message =  "<script> alert('Order exceeds available stock! Only {$current_stock} left.'); window.location.href='index.php';</script>";
    } else {
        $sql_insert = "INSERT INTO orders (product_id, product_name, product_price, total_amount, customer_name, total_order)
                       VALUES ('$product_id', '$product_name', '$price', '$total_amount', '$customer_name', '$total_order')";
    }

    if (mysqli_query($conn, $sql_insert)) {
        $new_stock = $current_stock - $total_order;
        $sql_update = "UPDATE products SET product_stocks='$new_stock' WHERE product_id='$product_id'";
        mysqli_query($conn, $sql_update);

      echo  $message = "<script> alert('Order placed successfully!'); window.location.href='index.php';</script>";
    } else {
        $message = "Error: " . mysqli_error($conn);
    }
}
?>