<?php

$title = "Blush Botanique - Utilisateurs";

ob_start();
?>

<div class="container my-5">
<h1 class="text-center mb-4 "> Utilisateurs</h1>

    <div class="table-responsive">
        <table class="table table-borderless shadow-sm rounded-3 overflow-hidden">
            <thead style="background-color: #FE94B4; color: white;">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Prenom</th>
                    <th scope="col">email</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Action</th>

                </tr>
            </thead>
            <tbody class="table-light">
                <?php foreach ($users as $u): ?>
                    <tr class="align-middle">
                        <th scope="row"><?= $u->getId() ?></th>
                        <td class="fw-semibold text-dark"><?= $u->getNom() ?></td>
                        <td><?= $u->getPrenom() ?></td>
                        <td><?= $u->getEmail() ?></td>
                        <td><?= $u->getStatut() ?></td>
                        <td>
  <a href="index.php?action=updateUser&id=<?= $u->getId() ?>" class="btn btn-sm btn-outline-warning me-2">
    <i class="fa-solid fa-pen"></i>
  </a>
  <a href="index.php?action=deleteUser&id=<?= $u->getId() ?>" class="btn btn-sm btn-outline-danger">
    <i class="fa-solid fa-trash"></i>
  </a>
</td>

                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </div>
</div>

<?php
$content = ob_get_clean();
require "view/template.php";


?>
