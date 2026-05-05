<?php

class Person {

    public $person_name ;
    public $person_age ;
    public $person_address ;


}

$p1 = new Person();
$p1->person_name = "raghad" ;
$p1 ->person_age = 20;
$p1->person_address = "lod";

echo $p1->person_name ." ".  $p1->person_address . " ".$p1->person_age; 

