<?php

require_once __DIR__.'../../vendor/autoload.php';
require_once __DIR__.'../../controller/Showcontroller.php';

$router->map('GET','/show/list/[i:id]',function($id){
    $controller=new Showcontroller();
    $controller->list($id);
},'api_show_list');

$router->map('GET','/show/[i:id]',function($id){
    $controller = new Showcontroller();
    $controller->getshow($id);
},'api_show_detail');

?>