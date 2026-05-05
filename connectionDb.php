<?php

class ConnectionDb{
public $host = "localhost" ;
public $username = "root";
public $password = "";
public $conn ;

public function __construct($dbname)
{
$this->conn = mysqli_connect($this->host , $this->username , $this->password , $dbname);
if($this->conn){
echo $dbname . " Data base connection";
}else{
    echo " connection feiled";
}

}

public function getconnection(){
return $this->conn;
}
}

$c1 = new ConnectionDb("oop_test");
$c1->getconnection();