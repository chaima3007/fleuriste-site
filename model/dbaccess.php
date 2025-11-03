<!-- dbaccess.php -->
<?php
function dbConnect(){
    //connexion à la bd
    // retourne PDO ou null
    $ctxDb = null;
    $cnxStr="mysql:host=localhost;dbname=store;charset=utf8";
    try{
        $ctxDb=new PDO(
            $cnxStr,
            "root", "",
            array(
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8")
        );
        
    }catch(PDOException $ex){
        var_dump($ex->getMessage());
        die("Erreur de connexion à la base de données");
    }finally{
        return $ctxDb;
    }
}

?>