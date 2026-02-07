<?php

namespace App;

class Supplies
{
    private string $name;
    private float $price;
    public readonly int $serial;
    public static int $counter = 0;

    public function __construct(string $name = "None",float $price = 0)
    {
        $this->serial = self::$counter;
        self::$counter++;
        $this->name = $name;
        $this->price = $price;
    }
    
    public function setName(string $name):void{
        $this->name = $name;
    }
    public function getName():string{
        return $this->name;
    }

    public function setPrice(float $price):void{
        if($price >= 0){
           $this->price = $price; 
        }
        else{
            $this->price = 0;
        }
    }
    public function getPrice():string{
        return $this->price . " ₽";
    }
}