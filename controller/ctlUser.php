<?php

require_once "model/User.php";


function ctlgetAllUsers(){
    $users = getAllUsers();
    require_once "view/show_users.php";
}


function ctlSignup(){

    if (isset($_POST['creer'])) {
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $email = htmlspecialchars($_POST['email']);
        $password = htmlspecialchars($_POST['password']);
        $statut = "CLIENT";
        $user = new User();
        $user->setNom($nom);
        $user->setPrenom($prenom);
        $user->setEmail($email);
        $user->setPassword($password);
        $user->setStatut($statut);
        addUser($user);
        $_SESSION["user"] = $user;
        header("Location: index.php?action=home");
        # code...
    }

    

    require_once "view/sign_up.php";

}

function ctlUpdateUser(){
    if (isset($_GET['id'])) {
        $id = htmlspecialchars($_GET['id']);
        $user = getUserById($id);
        if (isset($_POST['update'])) {
            $nom = htmlspecialchars($_POST['nom']);
            $prenom = htmlspecialchars($_POST['prenom']);
            $email = htmlspecialchars($_POST['email']);
            //$password = htmlspecialchars($_POST['password']);
            
            $user->setNom($nom);
            $user->setPrenom($prenom);
            $user->setEmail($email);
            //$user->setPassword($password);

            updateUser($user);
            header("Location: index.php?action=getAllUsers");
        }
    }else{
        header("Location: index.php?action=getAllUsers");
    }
    require_once "view/update_user.php";
}

function ctlDeleteUser(){
    if (isset($_GET['id'])) {
        $id = htmlspecialchars($_GET['id']);
        deleteUser($id);
        header("Location: index.php?action=getAllUsers");
    }else{
        header("Location: index.php?action=getAllUsers");
    }
}


?>