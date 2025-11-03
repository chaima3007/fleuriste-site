<?php
$accessList = [
    'home' => [],
    'getAllProds'  => [],
    'addProduit'  => ['USER', 'ADMIN'],
    'editProduit'  => ['USER', 'ADMIN'],
    'getAllCategories'  => ['USER', 'ADMIN'],
    'updateUser'  => [ 'ADMIN'],
    'getAllUsers'=>['ADMIN'],
    'addCategorie'  => ['USER', 'ADMIN'],
    'deleteUser'  => [ 'ADMIN'],
    'signup'  => [],
    'login'  => [],
    'logout'  => [],
    'showCart' => [],
    'addcart' => [],
    'confirm_order' => ['CLIENT'],
    'order' => ['CLIENT'],
    'deleteFromCart' => [],
    'decreaseFromCart' => [],
    'deleteCart' => []
]


?>