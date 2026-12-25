<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');



// product
$routes->get('product-digital/import', 'Product::import_dflash_product');
$routes->get('product-digital/category/(:any)', 'Product::category/$1');
$routes->post('product-digital/list_nominal', 'Product::ajxNominalList');
$routes->post('product-digital/open_order', 'Product::ajxOpenOrder');


// Transaksi
$routes->get('riwayat', 'Order::riwayat');
$routes->post('transaksi/cari', 'Order::ajxFind');
$routes->get('status', 'Order::status_pesanan');

// Admin
$routes->get('bantuan', 'Admin::bantuan');