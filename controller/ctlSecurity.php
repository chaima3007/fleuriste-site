<?php

// La fonction login n’a rien à voir avec le modèle User,
//  elle concerne la sécurité de l’application.

require_once "model/user.php";
require_once "access.php";


// function ctlLogin(string $email, string $password){
//     $user = getUserByEmail($email);
//     if($user){
//         if($user->chekPassword($password)){
//             $_SESSION["user"] = $user;
            
//         }
//     }
// }
function ctlLogin(){
    
   
    if(isset($_POST["email"]) && isset($_POST["password"])){
        $email = htmlspecialchars( $_POST["email"]);
        $password = htmlspecialchars($_POST["password"]);
        $user = getUserByEmail($email);
        if($user){
            if($user->chekPassword($password, $user->getPassword())){
                $_SESSION["user"] = $user;
                header("Location: index.php?action=home");
            }else{
                header("Location: index.php?action=login&error=1");
            }
        }else{
            header("Location: index.php?action=login&error=2");
        }
      
    }
    require "view/show_login.php";
}

function ctlLogout(){
    unset($_SESSION["user"]);
    setcookie("PHPSESSID", '', time()-3600);
    header("Location: index.php?action=home");

}

function getAccess(string $action){
    global $accessList;
    $ret = false;
    $actionStatut = [];

    if (isset($_SESSION["user"])) {
        $user = $_SESSION["user"];
        $userStatus = $user->getStatut();
        
        if (isset($accessList[$action])) {
            $actionStatut = $accessList[$action];
            
      
            if (in_array($userStatus, $actionStatut)) {
                $ret = true;
            }
        }
    }

    return $ret;
}

function ctlAccessDenied(){
    require_once 'access_denied.php';
}