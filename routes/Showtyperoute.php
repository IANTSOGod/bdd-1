<?php

require_once __DIR__.'../../vendor/autoload.php';
require_once __DIR__.'../../controller/ShowTypecontroller.php';

$router->map('GET','/showtype/list',function(){
    $controller=new ShowTypecontroller();
    $controller->list();
},'api_showtype_list')

?>