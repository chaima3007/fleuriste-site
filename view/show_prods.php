<?php

$title = "Blush Botanique - Produits";

ob_start();
?>


<div class="container my-5">
  <h1 class="text-center mb-5" > Nos Produits</h1>
  <?php if(isset($_SESSION['user']) && ($_SESSION['user']->getStatut() == 'ADMIN' || $_SESSION['user']->getStatut() == 'USER')): ?>
    <div class="text-end mt-4 mb-4">
      <a href="index.php?action=addProduit" class="btn" style="background: #FE94B4; color: white;">
        <i class="fa-solid fa-plus"></i> Ajouter un Produit
      </a>
    </div>
  <?php endif; ?>

  <div class="row row-cols-1 row-cols-md-4 g-5">
    <?php foreach ($prods as $p): ?>
      <div class="col">
        <div class="card h-100 shadow-sm border-0">
          <img src="<?= $p->getImage() ?>" class="card-img-top" alt="<?= $p->getNom() ?>" style="height: 250px; object-fit: cover;">
          <div class="card-body">
            <h5 class="card-title text-primary-emphasis"><?= $p->getNom() ?></h5>
            <p class="card-text text-muted small"><?= substr($p->getDescription(), 0, 100) ?>...</p>
            <span class="badge rounded-pill" style="background-color: #FE94B4; color: white;">
              <?= $p->getCategorieNom() ?>
            </span>
          </div>
          <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <span class="fw-bold text-dark"><?= $p->getPrix() ?> €</span>

            <?php if (!isset($_SESSION['user']) || $_SESSION['user']->getStatut() == 'CLIENT'): ?>
              <a href="index.php?action=addcart&id=<?= $p->getId() ?>" class="btn">
                <i class="fa-solid fa-cart-plus"></i>
              </a>
            <?php elseif ($_SESSION['user']->getStatut() == 'ADMIN' || $_SESSION['user']->getStatut() == 'USER'): ?>
              <div class="d-flex gap-2">
                <a href="index.php?action=editProduit&id=<?= $p->getId() ?>" class="btn btn-sm btn-outline-warning">
                  <i class="fa-solid fa-pen"></i>
                </a>
                <a href="index.php?action=deleteProduit&id=<?= $p->getId() ?>" class="btn btn-sm btn-outline-danger">
                  <i class="fa-solid fa-trash"></i>
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

 
</div>

</div>

<?php
$content = ob_get_clean();
require "view/template.php";


?>
