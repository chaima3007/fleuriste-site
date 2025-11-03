<?php
$title = "Validation de la commande";
ob_start();
?>

<div class="container py-5">
  <h1 class="text-center mb-5">📦 Confirmation de commande</h1>
  <?php if (isset($_SESSION['error'])): ?>
  <div class="alert alert-danger text-center">
    <?= $_SESSION['error']; unset($_SESSION['error']); ?>
  </div>
<?php endif; ?>

  <?php if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])): ?>
    <div class="row">

      <!-- 🧾 Colonne gauche : Résumé du panier -->
      <div class="col-md-6 mb-4">
        <div class="card shadow-sm">
          <div class="card-header bg-success text-white fw-bold">
            Votre commande
          </div>
          <div class="card-body">
            <ul class="list-group list-group-flush">
              <?php 
              $total = 0;
              $quantiteTotale = 0;
              foreach ($prods as $p): 
                $q = $_SESSION["panier"][$p->getId()];
                $sousTotal = $p->getPrix() * $q;
                $total += $sousTotal;
                $quantiteTotale += $q;
              ?>
              <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= $p->getNom() ?> <span><?= $q ?> × <?= number_format($p->getPrix(), 2) ?>€</span>
              </li>
              <?php endforeach; ?>
            </ul>

            <hr>
            <p class="mt-3">
              <strong>Quantité totale :</strong> <?= $quantiteTotale ?> article(s)<br>
              <strong>Total à payer :</strong> <?= number_format($total, 2) ?> €
            </p>
          </div>
        </div>
      </div>

      <!-- 📋 Colonne droite : Formulaire de validation -->
      <div class="col-md-6">
        <div class="card shadow-sm">
          <div class="card-header bg-light fw-bold">Informations de livraison</div>
          <div class="card-body">
            <form action="index.php?action=order" method="POST">
              <div class="mb-3">
                <label for="nom" class="form-label">Nom</label>
                <input type="text" name="nom" id="nom" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="prenom" class="form-label">Prénom</label>
                <input type="text" name="prenom" id="prenom" class="form-control" required>
              </div>

              <div class="mb-3">
                <label for="adresse" class="form-label">Adresse</label>
                <textarea name="adresse" id="adresse" rows="3" class="form-control" required></textarea>
              </div>

              <div class="mb-3">
                <label for="tel" class="form-label">Téléphone</label>
                <input type="tel" name="tel" id="tel" class="form-control" required>
              </div>

              <button type="submit" class="btn btn-success w-100 mt-3">✅ Confirmer la commande</button>
            </form>
          </div>
        </div>
      </div>

    </div>
  <?php else: ?>
    <div class="alert alert-info text-center">
      Votre panier est vide. <a href="index.php?action=getAllProds" class="btn btn-outline-primary ms-2">Voir les produits</a>
    </div>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
require "view/template.php";
?>
