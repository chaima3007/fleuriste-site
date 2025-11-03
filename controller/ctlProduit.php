<?php

require_once "model/produit.php";


//Tous les produits

function ctlGetAllProds(){
    // réqupérer les produits à partir du model
    $prods = getAllProdWithCategories();
    
    //construire la vue 
    require "view/show_prods.php";
}

function ctlAddProduit() {
    if (isset($_POST["addProduit"])) {
        $prod = new Produit();
        $prod->setNom(htmlspecialchars($_POST["nom"]))
             ->setDescription(htmlspecialchars($_POST["description"]))
             ->setPrix(htmlspecialchars($_POST["prix"]))
             ->setCategorieId(htmlspecialchars($_POST["categorie"]));

        // Gestion de l'image uploadée
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . "/../img/produits/"; // chemin physique correct
            $imgName = time() . '_' . basename($_FILES['image']['name']);
            $uploadPath = $uploadDir . $imgName;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                // le chemin relatif pour affichage dans HTML
                $prod->setImage("img/produits/" . $imgName);
            } else {
                echo "❌ Erreur lors du téléchargement de l'image";
                $prod->setImage("img/produits/default.jpg"); // chemin relatif vers ton image par défaut
            }

        } else {
            $prod->setImage("public/img/produits/default.jpg"); // image par défaut
        }

        addProduit($prod);
        header("Location: index.php?action=getAllProds");
    }

    $categories = getAllCategories();
    require "view/ajouter_Produit.php";
}
function ctlEditProduit() {
    if (isset($_GET['id'])) {
        $id = (int) $_GET['id'];
        $prod = getProdById($id);

        if (isset($_POST['editProduit'])) {
            $prod->setNom(htmlspecialchars($_POST['nom']))
                 ->setDescription(htmlspecialchars($_POST['description']))
                 ->setPrix(htmlspecialchars($_POST['prix']))
                 ->setCategorieId(htmlspecialchars($_POST['categorie']));

            // Gestion de l'image : si une nouvelle est uploadée
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imgName = time() . '_' . basename($_FILES['image']['name']);
                $uploadDir = __DIR__ . '/../img/produits/';
                $uploadPath = $uploadDir . $imgName;

                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    $prod->setImage("img/produits/" . $imgName);
                }
            }

            updateProduit($prod);
            header("Location: index.php?action=getAllProds");
        }

        $categories = getAllCategories();
        require "view/update_prod.php";
    }
}


function getProdsFromCart(){
    $prods=[];
    //extraire du panier la liste des produits (clé)
    $prodIDs = array_keys(($_SESSION['panier']));
    if(!empty($prodIDs)){
        //récuperer les détails des produits du panier
        $prods=getselectedProduit($prodIDs);
        return $prods;
    }
}

?>
