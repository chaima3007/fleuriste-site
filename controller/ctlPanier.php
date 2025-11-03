<?php


function createCart(){
    if (!isset($_SESSION['panier'])) {
        $_SESSION['panier'] = [];
        
    }
    return true;

}


function ctlShowCart(){
    
    if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
        $prods = getProdsFromCart(); // Récupère les produits

        
    }
    require "view/show_cart.php";
}

function deleteCarte(){
    if (isset($_SESSION['panier']) && count($_SESSION['panier']) > 0) {
        unset($_SESSION['panier']);
        header("Location: index.php?action=showCart");
    }
}

function ctlAddProdCart(){

    if (isset($_GET['id'])) {
        $prodId = $_GET['id'];
        if (createCart()) {
            if (isset($_SESSION['panier'])) {
                $_SESSION['panier'][$prodId]++ ;
                
            }else{
                
                $_SESSION['panier'][$prodId] = 1 ;
            }
        }
        header("Location: index.php?action=showCart");
    }

}
function ctlDecreaseProdCart(){
    if (isset($_GET['id'])) {
        $prodId = $_GET['id'];
        
            if (isset($_SESSION['panier'][$prodId])) {
                $_SESSION['panier'][$prodId]-- ;
                
            }
            if ($_SESSION['panier'][$prodId] <= 0) {
                unset($_SESSION['panier'][$prodId]);
            }
            if (isset($_SESSION['panier']) && count($_SESSION['panier']) <= 0) {
                unset($_SESSION['panier']);
                
            }
        
        header("Location: index.php?action=showCart");
    }
}
function deleteProdFromCart(){
    if (isset($_GET['id'])) {
        $prodId = $_GET['id'];
        if (isset($_SESSION['panier'][$prodId])){
            unset($_SESSION['panier'][$prodId]);
        }
        if (isset($_SESSION['panier']) && count($_SESSION['panier']) <= 0) {
            unset($_SESSION['panier']);
            
        }
        header("Location: index.php?action=showCart");
    }

}


?>

