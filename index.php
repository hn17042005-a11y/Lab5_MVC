<?php
require 'vendor/autoload.php';

use App\Controllers\ProductController;

$page = $_GET['page'] ?? 'product-list';

switch ($page) {
    case 'product-list':
        (new ProductController())->index();
        break;

    case 'product-detail':
        (new ProductController())->detail();
        break;

    case 'product_add':
        (new ProductController())->create();
        break;

    case 'product-store':
        (new ProductController())->store();
        break;

    case 'product-edit':
        (new ProductController())->edit();
        break;

    case 'product-update':
        (new ProductController())->update();
        break;

    default:
        echo "404 Not Found";
        break;
}
