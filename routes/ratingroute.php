<?php

require_once __DIR__.'/../vendor/autoload.php';
require_once __DIR__.'/../controller/Ratingcontroller.php';

$router->map('GET','/rating/list',function(){
    $controller=new RatingController;
    $controller->list();
},'api_ratinglist')

?>