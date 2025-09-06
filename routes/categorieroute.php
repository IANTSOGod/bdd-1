<?php

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../controller/Categoriecontroller.php';

$router->map('GET','/categorie/list',function(){
    $controller=new Categoriecontroller;
    $controller->list();
},'api_categorie_list');

?>