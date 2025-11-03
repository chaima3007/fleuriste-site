<?php

class OrderLine {
    private int $id;
    private int $order_id;
    private int $prod_id;
    private float $montant;
    private int $quantite;

    // Getter et Setter pour $id
    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): self {
        $this->id = $id;
        return $this;
    }

    // Getter et Setter pour $order_id
    public function getOrderId(): int {
        return $this->order_id;
    }

    public function setOrderId(int $order_id): self {
        $this->order_id = $order_id;
        return $this;
    }

    // Getter et Setter pour $prod_id
    public function getProdId(): int {
        return $this->prod_id;
    }

    public function setProdId(int $prod_id): self {
        $this->prod_id = $prod_id;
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

    // Getter et Setter pour $quantite
    public function getQuantite(): int {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): self {
        $this->quantite = $quantite;
        return $this;
    }
}
function createOrderLine(OrderLine $orderLine): bool {
    $sqlReq = "INSERT INTO commande_ligne (order_id, prod_id, montant, quantite) 
               VALUES (:order_id, :prod_id, :montant, :quantite)";
    $ret = false;

    try {
        $ctxDb = dbConnect(); 
        $req = $ctxDb->prepare($sqlReq);

        $req->bindValue(':order_id', $orderLine->getOrderId(), PDO::PARAM_INT);
        $req->bindValue(':prod_id', $orderLine->getProdId(), PDO::PARAM_INT);
        $req->bindValue(':montant', $orderLine->getMontant(), PDO::PARAM_STR);
        $req->bindValue(':quantite', $orderLine->getQuantite(), PDO::PARAM_INT);

        $ret = $req->execute();
    } catch (PDOException $ex) {
        var_dump($ex->getMessage());
        die();
    }

    return $ret; 
}
?>