<?php
require_once '../app/models/Product.php';

class ProductController {

    public function shop() {
        $product = new Product();
        $products = $product->getAll();

        require '../app/views/pages/shop.php';
    }

    public function view() {
        $id = $_GET['id'];

        $product = new Product();
        $singleProduct = $product->getById($id);

        require '../app/views/pages/view_page.php';
    }
}
