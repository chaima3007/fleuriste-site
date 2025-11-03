<?php

$title = "Blush Botanique - Produits";

ob_start();
?>


<div class="container my-5">
<h1 class="text-center mb-4 "> Votre panier</h1>

<?php
if (isset($_SESSION['panier'])) {?>

<div class="row col-12">
    <!-- Colonne du tableau (à gauche) -->
    <div class="col-lg-9 col-12 mb-4">
        <div class="table-responsive">
            <table class="table table-borderless shadow-sm rounded-3 overflow-hidden">
                <thead style="background-color: #FE94B4; color: white;">
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Nom</th>
                        
                        <!-- <th scope="col">Prix</th> -->
                        <th scope="col">Quantité</th>
                        <th scope="col">Total</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody class="table-light">
                    <?php 
                    $total = 0;
                    $totalQuantite = 0;
                    foreach ($prods as $p): 
                        $quantite = $_SESSION['panier'][$p->getId()];
                        $sousTotal = $p->getPrix() * $quantite;
                        $total += $sousTotal;
                        $totalQuantite += $quantite;
                    ?>
                    <tr class="align-middle">
                        <th scope="row"><?= $p->getId() ?></th>
                        <td class="fw-semibold text-dark"><?= $p->getNom() ?></td>
                   
                        <!-- <td><?= number_format($p->getPrix(), 2) ?>€</td> -->
                        <td>
                        
                        <a href="index.php?action=decreaseFromCart&id=<?= $p->getId()?>"><i class="fa-solid fa-minus"></i></a>
                          
                       
                            <?= $quantite ?>
                            <a href="index.php?action=addcart&id=<?= $p->getId()?>"><i class="fa-solid fa-plus"></i></a>
                            
                            
                        
                        </td>
                        <td><?= number_format($sousTotal, 2) ?>€</td>
                        <td>
                            <a href="index.php?action=deleteFromCart&id=<?= $p->getId() ?>" class="btn btn-sm btn-outline-danger">
                                <i class="fa-solid fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Colonne de la carte récap (à droite) -->
    <div class="col-lg-3 col-12">
        <div class="card shadow h-100">
            <div class="card-body d-flex flex-column justify-content-between">
                <div>
                    <h5 class="card-title">🧾 Résumé du panier</h5>
                    <p class="card-text">
                        <strong>Quantité totale :</strong> <?= $totalQuantite ?> article(s)<br>
                        <strong>Total général :</strong> <?= number_format($total, 2) ?> €
                    </p>
                </div>
                <div class="mt-3 d-grid gap-2">
                    <a href="index.php?action=deleteCart" class="btn btn-warning">
                         Vider le panier
                    </a>
                    <a href="index.php?action=validete_order" class="btn btn-success">
                        commander
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

   <?php
}else {
    
    ?>
    <div class="d-flex flex-column align-items-center justify-content-center py-5">
        <h4 class="text-muted mb-3">🛒 Votre panier est vide...</h4>
        <a href="index.php?action=getAllProds" class="btn btn-outline-primary">
            🌸 Voir nos produits
        </a>
    </div>
<?php 
}
?>
</div> 
<?php
$content = ob_get_clean();
require "view/template.php";


?>
