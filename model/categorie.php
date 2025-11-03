<?php
require_once 'model/dbaccess.php';
class Categorie{
    private $id;
    private $nom;
    private $description;
    
    
    public function getId() {
        return $this->id;
    }
    
    public function getNom() {
        return $this->nom;
    }
    
    public function getDescription() {
        return $this->description;
    }
    public function setId($id) {
        $this->id = $id;

    }
    public function setNom($nom) {
        $this->nom = $nom;
    }
    public function setDescription($description) {
        $this->description = $description;
    }

}

//********************* */
//     CRUD CATEGORIE
//********************* */

function getAllCategories() {
    $categories = [];
    $sqlReq = "SELECT * FROM categorie";
    try{
        $ctxDb = dbConnect();
        $req= $ctxDb->query($sqlReq);
        $req->setFetchMode(PDO::FETCH_CLASS, "Categorie");
        $categories = $req->fetchAll();

    } catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $categories;
    }
}


//create categorie 
function addCategorie(Categorie $cat) {
    try{
        $ctxDb = dbConnect();
        $sqlReq = "INSERT INTO categorie (nom, description) VALUES (:nom, :description)";

        $req = $ctxDb->prepare($sqlReq);
        $req->bindValue(':nom', $cat->getNom(), PDO::PARAM_STR);
        $req->bindValue(':description', $cat->getDescription(), PDO::PARAM_STR);
        return $req->execute();
    } catch (PDOException $ex) {
        var_dump($ex->getMessage());
        return false;
    }
}