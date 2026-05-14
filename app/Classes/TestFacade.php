<?php
namespace App\Classes;

use Illuminate\Support\Facades\Facade;

class TestFacade extends Facade{
    protected static function getFacadeAccessor()
    {
        return 'test';  ///implic bind
          }
}
?>
