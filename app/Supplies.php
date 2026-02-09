<?php

namespace App;

use LDAP\Result;

class Supplies
{
    private string $name;
    private float $price;
    public bool $rebateflag;
    public readonly int $serial;
    public static int $counter = 1;
    public const REBATE = 10;
    public int $rebate = 10;

    private function countDiscountPrice(float $price):float{
        $tenprocent = ($price/100)*self::REBATE;
        $result = $price - $tenprocent;
        return $result;
    }

    public function __construct(string $name = "None",float $price = 0,bool $rebateflag)
    {
        $this->serial = self::$counter;
        self::$counter++;
        $this->name = $name;

        $this->rebateflag = $rebateflag;
        if($rebateflag == true){
            $this->price = self::countDiscountPrice($price);
        }
        else{
            $this->price = $price;
        }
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