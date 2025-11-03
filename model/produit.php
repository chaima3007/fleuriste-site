<?php
require_once 'model/dbaccess.php';
class Produit{
    private int $id;
    private string $nom;
    private string $description;
    private int $categorie_id;
    private string $categorie_nom;
    private float $prix;
    private string $image; 

    public function getImage(): string {
        return $this->image;
    }
    
    public function setImage(string $image): self {
        $this->image = $image;
        return $this;
    }

    //creer les getters et setters
    public function getId(): int {
        return $this->id;
    }
    public function getNom(): string {
        return $this->nom;
    }
    public function getDescription(): string {
        return $this->description;
    }
    public function getCategorieId(): int {
        return $this->categorie_id;
    }
    public function getPrix(): float{
        return $this->prix;
    }
    public function getCategorieNom(): string {
        return $this->categorie_nom;
    }
    public function setPrix(float $prix):self {
        $this->prix = $prix;
        return $this;
    }
    public function setId(int $id): self {
        $this->id = $id;
        return $this;
     
    }
    public function setNom(string $nom): self {
        $this->nom = $nom;
        return $this;
    }
    public function setDescription(string $description): self {
        $this->description = $description;
        return $this;
    }
    public function setCategorieId(int $categorie_id): self {
        $this->categorie_id = $categorie_id;
        return $this;
    }
    public function setCategorieNom(string $categorie_nom): self {
        $this->categorie_nom = $categorie_nom;
        return $this;
    }

}

//********************* */
//     CRUD PRODUIT
//********************* */

function getAllProds(){
    $prods = [];
    $sqlReq = "SELECT * FROM produit";
    try {
        $ctxDb = dbConnect();
        $req= $ctxDb->query($sqlReq);
        $req->setFetchMode(PDO::FETCH_CLASS, "Produit");
        $prods = $req->fetchAll();
        
    } catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $prods;
    }
}
function getAllProdWithCategories(){
    $prods = [];
    $sqlReq = "SELECT p.*, c.nom AS categorie_nom FROM produit p";
    $sqlReq .= " INNER JOIN categorie c ON p.categorie_id = c.id";
    try {
        $ctxDb = dbConnect();
        $req= $ctxDb->query($sqlReq);
        $req->setFetchMode(PDO::FETCH_CLASS, "Produit");
        $prods = $req->fetchAll();
        
    } catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $prods;
    }
}

function getProdById(int $id){
    $prod = null;
    $sqlReq = "SELECT * FROM produit";
    $sqlReq .= " WHERE id = :id";
    try {
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':id', $id, PDO::PARAM_INT);
        $req->setFetchMode(PDO::FETCH_CLASS, "Produit");
        $req->execute();
        $prod = $req->fetch();
    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $prod;
    }
    

}
function addProduit(Produit $prod){
    // $sqlReq = "INSERT INTO produit (nom, description, categorie_id, prix) VALUES (:nom, :description, :categorie_id, :prix)";
    $sqlReq = "INSERT INTO produit (nom, description, categorie_id, prix, image) 
           VALUES (:nom, :description, :categorie_id, :prix, :image)";

    try {
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':nom', $prod->getNom(), PDO::PARAM_STR);
        $req->bindValue(':description', $prod->getDescription(), PDO::PARAM_STR);
        $req->bindValue(':categorie_id', $prod->getCategorieId(), PDO::PARAM_INT);
        $req->bindValue(':prix', $prod->getPrix(), PDO::PARAM_STR);
        $req->bindValue(':image', $prod->getImage(), PDO::PARAM_STR);
        $req->execute();
    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    }
}


function getselectedProduit($prodIds){
    $prods = [];
    $sqlReq = "SELECT * FROM produit WHERE id IN(".implode(',', $prodIds).")";
    // var_dump($sqlReq);
    // die();

    try {
        $ctxDb = dbConnect();
        $req = $ctxDb->query($sqlReq);
        $req->setFetchMode(PDO::FETCH_CLASS, "Produit");
        $prods = $req->fetchAll(); // Récupère tous les produits
    } catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
    } finally {
        
        return $prods;

    }
}

function updateProduit(Produit $prod) {
    $sql = "UPDATE produit SET nom = :nom, description = :description, categorie_id = :categorie_id, prix = :prix, image = :image WHERE id = :id";

    try {
        $ctxDb = dbConnect();
        $stmt = $ctxDb->prepare($sql);
        $stmt->bindValue(':id', $prod->getId(), PDO::PARAM_INT);
        $stmt->bindValue(':nom', $prod->getNom(), PDO::PARAM_STR);
        $stmt->bindValue(':description', $prod->getDescription(), PDO::PARAM_STR);
        $stmt->bindValue(':categorie_id', $prod->getCategorieId(), PDO::PARAM_INT);
        $stmt->bindValue(':prix', $prod->getPrix(), PDO::PARAM_STR);
        $stmt->bindValue(':image', $prod->getImage(), PDO::PARAM_STR);
        $stmt->execute();
    } catch (PDOException $e) {
        var_dump($e->getMessage());
        die();
    }
}
