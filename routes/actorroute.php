<?php

require_once __DIR__ . '/../vendor/autoload.php'; 
require_once __DIR__ . '/../controller/Actorcontroller.php';

$router->map('GET', '/actor/list/[i:id]', function($id) {
    // $data = json_decode(file_get_contents('php://input'), true);
    // $username = $data['name'];
    // $email = $data['email'];
    // $password=$data['password'];
    $controller=new Actorcontroller();
    $controller->list($id);
}, 'api_actorlist');

