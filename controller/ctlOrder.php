<?php
require_once 'model/order.php';
require_once 'model/orderLine.php';
require_once 'model/produit.php';

function ctlOrderCart() {
    if (
        empty($_POST['nom']) || 
        empty($_POST['prenom']) || 
        empty($_POST['adresse']) || 
        empty($_POST['tel'])
    ) {
        $_SESSION['error'] = "Veuillez remplir tous les champs avant de valider la commande.";
        header("Location: index.php?action=validete_order");
        
        exit;
    }else{
        if (isset( $_SESSION['error'])) {
            unset($_SESSION['error']);
        }
    }
    
    if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
        $panier = $_SESSION['panier'];
        $order = new Order();
        $nbOrders = getNbOrders(); 

        $order->setRef("REF_MVC_" . ++$nbOrders) 
              ->setMontant(calculateCartTotal($panier)) 
              ->setDate(new DateTime()) 
              ->setUserId($_SESSION['user']->getId()); 

        $orderId = createOrder($order);

        if ($orderId > 0) {
           
            foreach ($panier as $prodId => $quantite) {
                $produit = getProdById($prodId); 
                if ($produit) {
                    $orderLine = new OrderLine();
                    $orderLine->setOrderId($orderId)
                              ->setProdId($prodId)
                              ->setMontant($produit->getPrix() * $quantite) 
                              ->setQuantite($quantite);

                    createOrderLine($orderLine); 
                    unset($_SESSION['panier']);
                    header("Location: index.php?action=confirm_order");
                }
            }

      
        } else {
            header("Location: index.php?action=orderError");
        }
    } else {
        header("Location: index.php?action=getAllProds");
    }
   
}

function calculateCartTotal(array $panier): float {
    $total = 0;
    foreach ($panier as $prodId => $quantite) {
        $produit = getProdById($prodId);
        if ($produit) {
            $total += $produit->getPrix() * $quantite;
        }
    }
    return $total;
}

function ctlValider(){
    if(isset($_SESSION['panier']) && !empty($_SESSION['panier'])){
        $prods = getProdsFromCart(); 
        require "view/validate_order.php";

    }else {
        header("Location: index.php?action=getAllProds");
    }

}
function ctlConfirmOrder(){
    require_once 'view/confirm_order.php';
}
?>