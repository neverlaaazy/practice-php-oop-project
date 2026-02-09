<?php

require_once("./vendor/autoload.php");
use App\Supplies;

echo "<link rel='stylesheet' href='style.css'>";
// $supplie1 = new Supplies();
// $supplie1->setName("Молоко");
// $supplie1->setPrice(99);

// echo "<hr>Товар: " . $supplie1->getName() . "; Цена = " . $supplie1->getPrice() . "<br><hr>";

$supplies = [
    new Supplies("Газировка",30,true),
    new Supplies("Шоколад",50,false),
    new Supplies("Кошачий корм",70,false),
    new Supplies("Молоко",90,true),
    new Supplies("Кофе",700,false)
];

echo "<div class='items'>";
foreach($supplies as $supplie){
    if($supplie->rebateflag == true){
        echo "<div class='supplie sup$supplie->serial'><p>" . $supplie->serial . " Товар: " . $supplie->getName() . ";</p> <p>Цена = " . $supplie->getPrice() . "</p><p> Скидка: ".$supplie->rebate."%</p></div>";
    }
    else{
        echo "<div class='supplie sup$supplie->serial'><p>" . $supplie->serial . " Товар: " . $supplie->getName() . ";</p> <p>Цена = " . $supplie->getPrice() . "</p></div>";
    }
}
echo "</div>";

