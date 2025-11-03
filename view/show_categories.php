<?php

$title = "Blush Botanique - Catégories";

ob_start();
?>

<div class="container my-5">
<h1 class="text-center mb-4 "> Nos Catégories</h1>

    <div class="table-responsive">
        <table class="table table-borderless shadow-sm rounded-3 overflow-hidden">
            <thead style="background-color: #FE94B4; color: white;">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Description</th>
                </tr>
            </thead>
            <tbody class="table-light">
                <?php foreach ($categories as $c): ?>
                    <tr class="align-middle">
                        <th scope="row"><?= $c->getId() ?></th>
                        <td class="fw-semibold text-dark"><?= $c->getNom() ?></td>
                        <td><?= $c->getDescription() ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="index.php?action=addCategorie" class="btn" style="background: #FE94B4;" type="submit"><i class="fa-solid fa-plus"></i>​ Ajouter une catégorie</a href="ajouter_categorie.php">
    </div>
</div>

<?php
$content = ob_get_clean();
require "view/template.php";


?>
