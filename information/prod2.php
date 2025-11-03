<?php
$title = "Blush Botanique - Produits";
ob_start();
?>

<div class="container my-5">
  <h1 class="text-center mb-5" style="color: #01C7BE;">🌸 Nos Produits</h1>

  <div class="row row-cols-1 row-cols-md-3 g-4">
    <?php foreach ($prods as $p): ?>
      <div class="col">
        <div class="card text-white border-0 shadow-sm" style="border-radius: 15px; overflow: hidden;">
          <div class="position-relative" style="height: 300px;">
            <img src="<?= $p->getImage() ?>" class="w-100 h-100" style="object-fit: cover;" alt="<?= $p->getNom() ?>">
            <div class="position-absolute bottom-0 w-100 p-3" style="background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);">
              <h5 class="fw-bold mb-1"><?= $p->getNom() ?></h5>
              <!-- <p class="small mb-1"><?= substr($p->getDescription(), 0, 80) ?>...</p> -->
              <div class="d-flex justify-content-between align-items-center">
                <span class="badge bg-light text-dark"><?= $p->getCategorieNom() ?></span>
                <span class="fw-bold"><?= $p->getPrix() ?> €</span>
              </div>
              <div class="mt-2 d-flex gap-2">
                <?php if (!isset($_SESSION['user']) || $_SESSION['user']->getStatut() == 'CLIENT'): ?>
                  <a href="index.php?action=addcart&id=<?= $p->getId() ?>" class="btn btn-sm btn-info"><i class="fa-solid fa-cart-plus"></i></a>
                <?php elseif ($_SESSION['user']->getStatut() == 'ADMIN' || $_SESSION['user']->getStatut() == 'USER'): ?>
                  <a href="index.php?action=editProduit&id=<?= $p->getId() ?>" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen"></i></a>
                  <a href="index.php?action=deleteProduit&id=<?= $p->getId() ?>" class="btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <?php if (isset($_SESSION['user']) && ($_SESSION['user']->getStatut() == 'ADMIN' || $_SESSION['user']->getStatut() == 'USER')): ?>
    <div class="text-end mt-4">
      <a href="index.php?action=addProduit" class="btn" style="background: #FE94B4; color: white;">
        <i class="fa-solid fa-plus"></i> Ajouter un Produit
      </a>
    </div>
  <?php endif; ?>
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