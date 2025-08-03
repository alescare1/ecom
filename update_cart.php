<?php
session_start();
include("includes/db.php");

$session_id = session_id();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $cart_id = intval($_POST['cart_id']);

    if ($action === 'update') {
        $quantity = intval($_POST['quantity']);
        $conn->query("UPDATE cart SET quantity = $quantity WHERE id = $cart_id AND session_id = '$session_id'");
    }

    if ($action === 'delete') {
        $conn->query("DELETE FROM cart WHERE id = $cart_id AND session_id = '$session_id'");
    }

    echo "OK";
}
