<?php

require_once "../classes/Product.php";

session_start();

$product_obj = new Product;
$product = $product_obj->getproduct();

$id = $_GET['id'];
$price = $product['price'];
$total_quantity = $product['quantity'];
$buy_quantity = $_SESSION['buy_quantity'];
$payment = $_POST['payment'];

$product_obj->payment($total_quantity, $buy_quantity, $payment, $price);

?>