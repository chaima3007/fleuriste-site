<?php
class Order {
    private int $id;
    private string $ref;
    private float $montant;
    private DateTime $date;
    private int $user_id;

    // Getter et Setter pour $id
    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): self {
        $this->id = $id;
        return $this;
    }

    // Getter et Setter pour $ref
    public function getRef(): string {
        return $this->ref;
    }

    public function setRef(string $ref): self {
        $this->ref = $ref;
        return $this;
    }

    // Getter et Setter pour $montant
    public function getMontant(): float {
        return $this->montant;
    }

    public function setMontant(float $montant): self {
        $this->montant = $montant;
        return $this;
    }

    // Getter et Setter pour $date
    public function getDate(): DateTime {
        return $this->date;
    }

    public function setDate(DateTime $date): self {
        $this->date = $date;
        return $this;
    }

    // Getter et Setter pour $user_id
    public function getUserId(): int {
        return $this->user_id;
    }

    public function setUserId(int $user_id): self {
        $this->user_id = $user_id;
        return $this;
    }
}


function createOrder(Order $order): int{
    $lastId = 0;
    
    $sqlReq = "INSERT INTO commande (ref, montant, user_id, date) 
    VALUES (:ref, :montant, :client, :date)";

    try {
    $ctxDb = dbConnect();
    $req= $ctxDb->prepare($sqlReq);
    
    $req->bindValue(':ref', $order->getRef(), PDO::PARAM_STR);
    $req->bindValue(':montant', $order->getMontant(), PDO::PARAM_STR);
    $req->bindValue(':client', $order->getUserId(), PDO::PARAM_INT);
    $req->bindValue(':date', $order->getDate()->format('Y-m-d H:i:s'), PDO::PARAM_STR);
   
    
    if ($req->execute()) {
        $lastId = intval($ctxDb->lastInsertId());

    }
    }catch (PDOException $ex) {
    var_dump($ex->getMessage());
    die();

    }

    return $lastId;

}

function getNbOrders(): int {
    $nbOrders = 0;
    $sqlReq = "SELECT COUNT(id) as nb_orders FROM commande";

    try {
        $ctxDb = dbConnect();
        $req = $ctxDb->prepare($sqlReq);
        $req->execute();

        $retNb = $req->fetch(PDO::FETCH_ASSOC);

        if ($retNb && isset($retNb['nb_orders'])) {
            $nbOrders = (int) $retNb['nb_orders']; 
        }
    } catch (PDOException $ex) {
        var_dump($ex->getMessage()); 
        die();
    }

    return $nbOrders;
}
?>