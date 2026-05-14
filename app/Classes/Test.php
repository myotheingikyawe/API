<?php

namespace App\Classes;

class Test{
    protected $name;
public function __construct($name=null){
   $this->name=$name;

}
public function execute(){
    return $this->name;
}
}




?>
