<?php

$title = "Blush Botanique - Produits";

ob_start();
?>

<div class="container my-5">
<h1 class="text-center mb-4 "style="color: #01C7BE;">🌸 Nos Produits</h1>

    <div class="table-responsive">
        <table class="table table-borderless shadow-sm rounded-3 overflow-hidden">
            <thead style="background-color: #FE94B4; color: white;">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Image</th>
                    <th scope="col">Nom</th>
                    <th scope="col" class="col-3">Description</th>
                    <th scope="col">Catégories</th>
                    <th scope="col">Prix</th>
                 
                        <th scope="col">Action</th>
                  

                </tr>
            </thead>
            <tbody class="table-light">
                <?php foreach ($prods as $p): ?>
                    <tr class="align-middle">
                        <th scope="row"><?= $p->getId() ?></th>
                        <td>
    <img src="<?= $p->getImage() ?>" alt="<?= $p->getNom() ?>" width="70" class="prod-img">
</td>


                        <td class="fw-semibold text-dark"><?= $p->getNom() ?></td>
                        <td><?= $p->getDescription() ?></td>
                        <td><?= $p->getCategorieNom() ?></td>
                        <td><?= $p->getPrix() ?>€</td>
                        
                        <?php
                    if (!isset($_SESSION['user']) || (isset($_SESSION['user']) && $_SESSION['user']->getStatut() == 'CLIENT')) {
                        ?>
                        <td><a href="index.php?action=addcart&id=<?= $p->getId()?>" class="btn btn-info"><i class="fa-solid fa-cart-plus"></i></a> </td>
                        
                        <?php
                    }elseif (isset($_SESSION['user']) && ($_SESSION['user']->getStatut() == 'ADMIN' || $_SESSION['user']->getStatut() == 'USER' )){
                        ?>
                          <td>
                          <a href="index.php?action=editProduit&id=<?= $p->getId() ?>" class="btn btn-sm btn-outline-warning me-2">
    <i class="fa-solid fa-pen"></i>
</a>

  <a href= "" class="btn btn-sm btn-outline-danger">
    <i class="fa-solid fa-trash"></i>
  </a>
</td>

                        
                        <?php
                    }
                    ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php
        if(isset($_SESSION['user'])){
            if($_SESSION['user']->getStatut() == 'ADMIN' || $_SESSION['user']->getStatut() == 'USER'){
            ?>
            <a href="index.php?action=addProduit" class="btn" style="background: #FE94B4;" type="submit"><i class="fa-solid fa-plus"></i>​ Ajouter un Produit</a href="ajouter_categorie.php">
            
            <?php 
        }}?>
    </div>
</div>

<?php
$content = ob_get_clean();
require "view/template.php";


?>
<style>
    .prod-img {
  width: 100px;
  height: 100px;
  object-fit: cover; /* Pour remplir le carré sans déformer */
  border-radius: 10px;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

</style>