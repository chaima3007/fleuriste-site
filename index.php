<?php
require_once "controller/ctlProduit.php";
require_once "controller/ctlHome.php";
require_once "controller/ctlCategorie.php";
require_once "controller/ctlSecurity.php";
require_once "controller/ctlUser.php";
require_once "controller/ctlPanier.php";
require_once "controller/ctlOrder.php";


session_start();

if(isset($_GET['action'])){
    $action = htmlspecialchars($_GET['action']);
    // if (!getAccess($action)) {
    //     ctlAccessDenied();
    // }
    
    switch($action){
        case 'home':
            
            ctlHome();
            break;

        case 'getAllProds':

            ctlGetAllProds();
            break;

        case 'getAllCategories':
            ctlGetAllCategories();
            break;
        case 'getAllUsers':
                ctlgetAllUsers();
            
            
            break;

        case 'addCategorie':
            ctlAddCategorie();
            break;
        case 'addProduit':
            ctlAddProduit();
            break;
        case 'editProduit':
            ctlEditProduit();
            break;
        case 'showCart':
            ctlShowCart();
            break;
        case 'addcart':
            ctlAddProdCart();
            break;
        case 'order':
            ctlOrderCart();
            break;
        case 'validete_order':
            ctlValider();
            break;
        case 'confirm_order':
            ctlConfirmOrder();
            
            break;
        case 'decreaseFromCart':
            ctlDecreaseProdCart();
            break;
        case 'deleteFromCart':
            deleteProdFromCart();
            break;
        case 'deleteCart':
            deleteCarte();
            break;
        case 'login':
            ctlLogin();
            break;
        case 'signup':
            ctlSignup();
            break;
        case 'logout':
            ctlLogout();
            break;
        case 'updateUser':
            ctlUpdateUser();
            break;
        case 'deleteUser':
            ctlDeleteUser();
            break;

        default:
            header("Location: index.php?action=home");
            break;
        }
}else{
    header("Location: index.php?action=home");
}


?>