<h1>page de test</h1>

<?php
require_once "model/produit.php";
require_once "model/categorie.php";
require_once "model/user.php";
require_once "model/order.php";
require_once "controller/ctlPanier.php";
$prods = getAllProds();
$prod = getProdById(1);
$cats = getAllCategories();

// $user = new User();
// $user->setNom("admin");
// $user->setPrenom("admin");
// $user->setEmail("admin@store.fr");
// $user->setPassword("admin123");
// $user->setStatut("ADMIN");

//     $ret = addUser($user);
    
    

     



session_start();

// $admin = $_SESSION["user"];
//var_dump($prods);
var_dump(getNbOrders());

