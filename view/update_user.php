<?php
$title = "Blush Botanique - Modifier Utilisateur";

ob_start();



?>

<div class="container my-5">
    <h1 class="text-center mb-4 "style="color: #01C7BE;"> Modifier Utilisateur</h1>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="POST" action="" class="shadow-sm rounded-3 p-4 bg-light">
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" name="nom" id="nom" value="<?= $user->getNom() ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="prenom" class="form-label">Prenom</label>
                    <input type="text" name="prenom" id="prenom" value="<?= $user->getPrenom() ?>" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" id="email" value="<?= $user->getEmail() ?>" class="form-control" required>
                </div>

                <div class="mb-3 text-center">
                    <button type="submit" name="update" class="btn btn-primary">Modifier</button>
                    <a href="index.php?action=getAllUsers" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
require "view/template.php";
?>
