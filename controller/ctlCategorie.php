<?php

require_once "model/categorie.php";

function ctlGetAllCategories(){
    // réqupérer les categories à partir du model
    $categories = getAllCategories();
    
    //construire la vue 
    require "view/show_categories.php";
}
function ctlAddCategorie(){

    require "view/ajouter_categorie.php";
    
    if (isset($_POST["addCategorie"])) {
        $cat = new Categorie();
        $cat->setNom(htmlspecialchars($_POST["nom"]))
            ->setDescription(htmlspecialchars($_POST["description"]));
        addCategorie($cat);
        header("Location: index.php?action=getAllCategories");
    
    }


    

}