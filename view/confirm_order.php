<?php
$title = "Commande confirmée";
ob_start();
?>

<div class="container py-5 text-center">
  <h1 class="text-success">🎉 Merci pour votre commande !</h1>
  <p class="mt-4 fs-5">
    Votre commande a été enregistrée avec succès. Nous vous contacterons bientôt pour la livraison. 📦<br>
    <a href="index.php?action=getAllProds" class="btn btn-primary mt-3">Continuer vos achats</a>
  </p>
</div>

<?php
$content = ob_get_clean();
require "view/template.php";
?>
