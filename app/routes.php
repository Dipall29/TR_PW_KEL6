<?php
/** @var Router $router */
$router->get('/',            [PageController::class,    'home']);
$router->get('/tentang',     [PageController::class,    'tentang']);
$router->get('/katalog',     [CatalogController::class, 'index']);
$router->get('/produk/{id}', [CatalogController::class, 'show']);
$router->get('/galeri',      [PageController::class,    'galeri']);
$router->get('/promo',       [PageController::class,    'promo']);
$router->get('/kontak',      [PageController::class,    'kontak']);
