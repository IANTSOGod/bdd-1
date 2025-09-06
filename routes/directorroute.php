<?php
 
require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../controller/Directorcontroller.php';

$router->map('GET','/director/list',function(){
    $controller=new DirectorController;
    $controller->list();
},'api_directorlist');


$router->map('GET','/director/[i:id]',function($id){
    $controller=new DirectorController;
    $controller->getshowmade($id);
},'api_directorshows')

?>