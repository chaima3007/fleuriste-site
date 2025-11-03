

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg shadow-sm py-3" style="background-color: #FFF0F5;">
  <div class="container">
    <!-- Logo / Marque -->
    <a class="navbar-brand fw-bold text-dark fs-4" href="index.php">
      <i class="fa-solid fa-seedling me-2 text-success"></i>Blush Flowers
    </a>

    <!-- Burger menu mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
      aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Contenu de la nav -->
    <div class="collapse navbar-collapse justify-content-between" id="navbarNavDropdown">
      <!-- Liens navigation -->
      <ul class="navbar-nav mx-auto gap-3">
        <li class="nav-item">
          <a class="nav-link text-dark" href="index.php">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="index.php?action=getAllProds">Produits</a>
        </li>

        <?php if (isset($_SESSION["user"])): ?>
          <?php if ($_SESSION["user"]->getStatut() == "ADMIN" || $_SESSION["user"]->getStatut() == "USER"): ?>
            <li class="nav-item">
              <a class="nav-link text-dark" href="index.php?action=getAllCategories">Catégories</a>
            </li>
            <li class="nav-item">
              <a class="nav-link text-dark" href="index.php?action=getAllUsers">Utilisateurs</a>
            </li>
          <?php endif; ?>
          <?php if ($_SESSION["user"]->getStatut() == "CLIENT" ): ?>
            <li class="nav-item position-relative">
  <a class="nav-link text-dark" href="index.php?action=showCart">
    <i class="fa-solid fa-basket-shopping me-1"></i> 
    <?php if (isset($_SESSION["panier"]) && !empty($_SESSION["panier"])): 
      $totalQuantite = array_sum(array_values($_SESSION["panier"]));
    
    ?>
      <span class="badge rounded-circle bg-success text-white position-absolute top-0 start-100 translate-middle px-2 py-1" style="font-size: 0.75rem;">
        <?= $totalQuantite; ?>
      </span>
    <?php endif; ?>
  </a>
</li>


           
          <?php endif; ?>
          <li class="nav-item">
            <a class="nav-link btn btn-outline-dark btn-sm ms-3 px-3" href="index.php?action=logout">Déconnexion</a>
          </li>
        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link btn btn-dark btn-sm ms-3 px-3" href="index.php?action=login">Se Connecter</a>
          </li>
        <?php endif; ?>
      </ul>

      <!-- Barre de recherche -->
      <form class="d-flex ms-3" role="search" action="index.php?action=rechercher" method="GET">
        <div class="input-group">
          <input type="search" class="form-control rounded-start-pill border-0" placeholder="Rechercher..." name="q">
          <button class="btn btn-success rounded-end-pill px-3" type="submit"><i class="fas fa-search"></i></button>
        </div>
      </form>
    </div>
  </div>
</nav>

<style>
  .navbar {
    font-family: 'Segoe UI', sans-serif;
  }

  .nav-link {
    font-weight: 500;
    transition: 0.3s ease;
  }

  .nav-link:hover {
    color: #01C7BE !important;
  }

  .form-control:focus {
    box-shadow: none;
  }

  .btn-outline-dark:hover {
    background-color: #01C7BE;
    color: white;
    border-color: #01C7BE;
  }

  .btn-dark:hover {
    background-color: #01C7BE;
    border-color: #01C7BE;
  }
</style>
