<?php
class User{
private $id;
private $nom;
private $prenom;
private $email;
private $password;
private $statut;

public function getId(){
    return $this->id;
}
public function getNom(){
    return $this->nom;
}
public function getPrenom(){
    return $this->prenom;
}
public function getEmail(){
    return $this->email;
}
public function getPassword(){
    return $this->password;
}
public function getStatut(){
    return $this->statut;
}
public function setId($id){
    $this->id = $id;
}
public function setNom($nom){
    $this->nom = $nom;
}
public function setPrenom($prenom){
    $this->prenom = $prenom;
}
public function setEmail($email){
    $this->email = $email;
}
public function setPassword($password){
    $this->password = $password;
}
public function setStatut($statut){
    $this->statut = $statut;
}

public function encryptPassword($clearPassword){
    return password_hash($clearPassword, PASSWORD_DEFAULT);

}
// decyptage du mot de passe
public function decryptPassword($hash){
    return password_hash($hash, PASSWORD_DEFAULT);
}

public function chekPassword($clearPassword,$hash){
    return password_verify($clearPassword, $hash);
}

}


// ********************* */
//       CRUD USER
// ********************* */

function getAllUsers(){
    $users = [];
    $sqlReq = "SELECT * FROM user";
    try {
        $ctxDb = dbConnect();
        $req= $ctxDb->query($sqlReq);
        $req->setFetchMode(PDO::FETCH_CLASS, "User");
        $users = $req->fetchAll();
        
    } catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $users;
    }
}

function getUserById(int $id){
    $user = null;
    $sqlReq = "SELECT * FROM user WHERE id = :id";
    try {
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':id', $id, PDO::PARAM_INT);
        $req->setFetchMode(PDO::FETCH_CLASS, "User");
        $req->execute();
        $user = $req->fetch();
    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $user;
    }
    

}
function getUserByEmail(string $email){
    $user = null;
    $sqlReq = "SELECT * FROM user WHERE email = :email";
    try {
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':email', $email, PDO::PARAM_STR);
        $req->setFetchMode(PDO::FETCH_CLASS, "User");
        $req->execute();
        $user = $req->fetch();
    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $user;
    }
    

}

function addUser(User $user){
    $ret = false;
    $hashPass = $user->encryptPassword($user->getPassword());

    $sqlReq = "INSERT INTO user (nom, prenom, email, password, statut)";
     $sqlReq .= "VALUES (:nom, :prenom, :email, :password, :statut)";
    try{
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':nom', $user->getNom(), PDO::PARAM_STR);
        $req->bindValue(':prenom', $user->getPrenom(), PDO::PARAM_STR);
        $req->bindValue(':email', $user->getEmail(), PDO::PARAM_STR);
        $req->bindValue(':password', $hashPass, PDO::PARAM_STR);
        $req->bindValue(':statut', $user->getStatut(), PDO::PARAM_STR);
        $ret = $req->execute();


    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $ret;
    }
}


function changeUserStatut(int $id, string $newStatus): bool{
    $ret = false;
    $sqlReq = "UPDATE user SET statut = :statut WHERE id = :id";
    try{
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':statut', $newStatus, PDO::PARAM_STR);
        $req->bindValue(':id', $id, PDO::PARAM_INT);
        $ret = $req->execute(); 
    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $ret;
    }
}
function updateUser(User $user){
    $ret = false;
    $sqlReq = "UPDATE user SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id";
    try{
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':nom', $user->getNom(), PDO::PARAM_STR);
        $req->bindValue(':prenom', $user->getPrenom(), PDO::PARAM_STR);
        $req->bindValue(':email', $user->getEmail(), PDO::PARAM_STR);
        $req->bindValue(':id', $user->getId(), PDO::PARAM_INT);
        $ret = $req->execute(); 
    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $ret;
    }
}

function deleteUser($id){
    $ret = false;
    $sqlReq = "DELETE FROM user WHERE id = :id";
    try{
        $ctxDb = dbConnect();
        $req= $ctxDb->prepare($sqlReq);
        $req->bindValue(':id', $id, PDO::PARAM_INT);
        $ret = $req->execute(); 
    }catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
      
    } finally {
        return $ret;
    }
}



