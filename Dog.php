<?php

class Dog
{
    private $name;
    private $size;
    private $age;
    private $color;


    public function __construct($name, $size, $age, $color)
    {
        $this->name = $name;
        $this->size = $size;
        $this->age = $age;
        $this->color = $color;
    }
 public function eat(){
    echo $this->name." the dog is eating";
 }
    public function setname($name) // setter
    {
        $this->name = $name;
    }
    public function getname() // getter
    {
        return $this->name;
    }
    public function setsize($size) // setter
    {
        $this->size = $size;
    }
    public function getsize() // getter
    {
        return $this->size;
    }
    public function setage($age) // setter
    {
        $this->age = $age;
    }
    public function getage() // getter
    {
        return $this->age;
    }
    public function setcolor($color) // setter
    {
        $this->color = $color;
    }
    public function getcolor() // getter
    {
        return $this->color;
    }
}


$dog1 = new Dog("hk" , 20 , 20 ,"dkkd");
// $dog1->setname("fff");
var_dump($dog1); // give me more information about object and classes
// echo $dog1->getname() . " " . $dog1->getsize().  " ". $dog1->getage() . " " . $dog1->getcolor();
echo "<br>";
$dog1->eat();
