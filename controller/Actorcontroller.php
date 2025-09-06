<?php

require_once __DIR__. '../../Models/Actor.php';

class Actorcontroller{

    public function __construct()
    {
    }

    public function list(){
        $listuser=Actor::all();
        header('Content-Type:application/json');
        if(sizeof($listuser)>0){
            echo json_encode($listuser);
        }
        else{
            http_response_code(404);
            echo json_encode(['message'=>"Aucun acteur"]);
        }
    }

}

?>