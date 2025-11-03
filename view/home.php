<?php

$title = "Blush Botanique";

ob_start();
?>

<div class="container-fluid">
  <div class="row">

    <!-- 🌸 Sidebar modernisée -->
    <div class="col-md-2 bg-white border-end p-4 shadow-sm" style="min-height: 100vh;">
      <h5 class="text-success fw-bold mb-4">Menu</h5>
      <ul class="nav flex-column gap-3">
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold d-flex align-items-center" href="#">
            <i class="fa-solid fa-house me-2"></i> Accueil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold d-flex align-items-center" href="#">
            <i class="fa-solid fa-seedling me-2"></i> Bouquets
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold d-flex align-items-center" href="#">
            <i class="fa-solid fa-leaf me-2"></i> Fleurs Séchées
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold d-flex align-items-center" href="#">
            <i class="fa-solid fa-pagelines me-2"></i> Fleurs en Pot
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark fw-semibold d-flex align-items-center" href="#">
            <i class="fa-solid fa-star me-2"></i> Compositions
          </a>
        </li>
      </ul>
    </div>

    <!-- 💐 Contenu principal -->
    <div class="col-md-10 p-5">

      <!-- Barre de recherche moderne -->
      <form class="d-flex justify-content-end mb-4" role="search">
        <div class="input-group w-50">
          <input class="form-control rounded-start-pill border-0 shadow-sm" type="search" placeholder="Rechercher une fleur..." aria-label="Search">
          <button class="btn btn-success rounded-end-pill px-4" type="submit">Rechercher</button>
        </div>
      </form>

      <!-- Texte d'accueil modernisé -->
      <div class="text-center mt-5">
        <h1 class="fw-bold display-4">Bienvenue chez <span style="color: #01C7BE;">Blush Flowers</span></h1>
        <p class="text-muted fs-5 mb-4">🌸 L’art floral au service de vos émotions 🌸</p>
        <p class="lead text-dark">
          Découvrez une sélection raffinée de <strong>bouquets frais</strong>, <strong>fleurs séchées</strong>, et 
          <strong>compositions florales</strong> confectionnées à la main avec passion.
        </p>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require "view/template.php";
?>
