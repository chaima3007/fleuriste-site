<?php

$title = "🌸Ajouter une Catégorie";

ob_start();
?>



<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
      <div class="col-md-6">
        <div class="shadow-sm p-5 rounded-4" style="background-color: #EFF3F5;">
          <h4 class="text-center mb-4" >Ajouter une Nouvelle Catégorie </h4>

          <form action="" method="POST">
            <div class="mb-3">
              <label for="nom" class="form-label">Nom de la catégorie</label>
              <input type="text" class="form-control" id="nom" name="nom" placeholder="Ex. : Fleurs Séchées" required>
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control" id="description" name="description" rows="3" placeholder="Ex. : Élégance naturelle et durable." required></textarea>
            </div>

            <div class="text-center">
              <button type="submit" name="addCategorie" class="btn px-4 py-2 btn-chercher" style="background-color: #A4D4A2; color: white;">Ajouter</button>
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