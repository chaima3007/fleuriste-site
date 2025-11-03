

<?php
$title = "Se connecter";
ob_start();
?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow rounded-4">
        <div class="card-body p-5">
          <h2 class="text-center mb-4">Connexion</h2>
          <form action="" method="post">
            <div class="mb-3">
              <label for="email" class="form-label">Adresse email</label>
              <input type="email" class="form-control" id="email" name="email" required placeholder="Entrez votre email">
            </div>
            <div class="mb-3">
              <label for="password" class="form-label">Mot de passe</label>
              <input type="password" class="form-control" id="password" name="password" required placeholder="Entrez votre mot de passe">
            </div>
            <div class="d-grid gap-2">
              <button type="submit" name="connecter" class="btn btn-success">Se connecter</button>
            </div>
            <div class="mt-3 text-center">
              <a href="index.php?action=signup">Pas encore inscrit ? Créez un compte</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .btn-success:hover {
    background-color: #89bb88;
    color: white;
  }
</style>

<?php
$content = ob_get_clean();
require "view/template.php";
?>

