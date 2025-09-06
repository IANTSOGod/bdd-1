<?php

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../controller/Countrycontroller.php';

$router->map('GET','/country/list',function(){
    $controller=new Countrycontroller();
    $controller->list();
},'api_countrylist');

?>