<?php

interface EmployeeInterface
{
    public function calculateSalary();
}

class Employee implements EmployeeInterface
{ //بيضل مطلع error غير اعمل استدعاء للfunction يلي فوق
    public $name;
    public $address;
    public $email;
    public $phone;
     public function calculateSalary()
    {
        return 0;
    }
}

class FullTimeEmployee extends Employee
{ // inherents  
    public $salary;

    public function __construct($name, $address, $email, $phone , $salary)
    {
        $this->name = $name;
        $this->address = $address;
        $this->email = $email;
        $this->phone = $phone;
        $this->salary = $salary;
    }
     public function calculateSalary()
    {
        return $this->salary;
    }
}


class PartTimeEmployee extends Employee
{ // inherents  
    public $hours;
    public $hourRate;

    public function __construct($name, $address, $email, $phone , $hours , $hourRate)
    {
        $this->name = $name;
        $this->address = $address;
        $this->email = $email;
        $this->phone = $phone;
        $this->hours = $hours;
        $this->hourRate = $hourRate;
    }
     public function calculateSalary()
    {
        return $this->hours * $this->hourRate;
    }
}

$ftm = new FullTimeEmployee("raghad" , "gaza" , "raghad@gmail.com" , "15245" , 5200);
 var_dump($ftm);
 echo $ftm->calculateSalary();

