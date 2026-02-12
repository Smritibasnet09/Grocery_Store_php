<?php
require_once '../app/models/Product.php';

class CartController {

    public function add() {
        session_start();

        $product_id = $_POST['product_id'];
        $qty = $_POST['qty'] ?? 1;

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $qty;
        } else {
            $_SESSION['cart'][$product_id] = $qty;
        }

        header("Location: /cart");
        exit;
    }

    public function remove() {
        session_start();
        $product_id = $_GET['id'];

        unset($_SESSION['cart'][$product_id]);

        header("Location: /cart");
        exit;
    }

    public function clear() {
        session_start();
        unset($_SESSION['cart']);

        header("Location: /cart");
        exit;
    }
}
