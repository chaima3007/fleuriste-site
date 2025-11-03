<?php

$title = "🌸Ajouter un Produit";

ob_start();
?>



<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
      <div class="col-md-6">
        <div class="shadow-sm p-5 rounded-4" style="background-color: #EFF3F5;">
          <h4 class="text-center mb-4" >Ajouter un nouveau produit</h4>

          <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
              <label for="nom" class="form-label">Nom du Produit</label>
              <input type="text" class="form-control" id="nom" name="nom" placeholder="" required>
            </div>
            <div class="mb-3">
              <label for="prix" class="form-label">Prix</label>
              <input type="text" class="form-control" id="prix" name="prix" placeholder="" required>
            </div>
            <div class="mb-3">
              <label for="categorie" class="form-label">Categorie</label>
                <select class="form-select" id="categorie" name="categorie" required>
                    <option selected disabled value="">Sélectionner une catégorie</option>
                    <?php foreach ($categories as $c): ?>
                    <option value="<?= $c->getId() ?>"><?= $c->getNom() ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" id="description" name="description" rows="3" placeholder="" required></textarea>
            </div>
            <div class="mb-3">
        <label for="image" class="form-label">Image du produit</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
    </div>


            <div class="text-center">
              <button type="submit" name="addProduit" class="btn px-4 py-2 btn-chercher" style="background-color: #A4D4A2; color: white;">Ajouter</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <?php
$content = ob_get_clean();
require "view/template.php";

?>

<style>
  .btn-chercher:hover{
 
    background-color: #89bb88;
    color: white;
  }
</style>