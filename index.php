<?php

require_once("./vendor/autoload.php");
use App\Supplies;

// $supplie1 = new Supplies();
// $supplie1->setName("Молоко");
// $supplie1->setPrice(99);

// echo "<hr>Товар: " . $supplie1->getName() . "; Цена = " . $supplie1->getPrice() . "<br><hr>";

$supplies = [
    new Supplies("Газировка",30),
    new Supplies("Шоколад",50),
    new Supplies("Кошачий корм",70)
];

foreach($supplies as $supplie){
    echo "<div class='supplie sup$supplie->serial'>id = " . $supplie->serial . "; Товар: " . $supplie->getName() . "; Цена = " . $supplie->getPrice() . "<br><div/>";
}

