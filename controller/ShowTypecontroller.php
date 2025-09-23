<?php

require_once __DIR__.'../../Models/ShowType.php';

class ShowTypecontroller{
    public function __construct()
    {
        
    }

    public function list(){
        $list_types=ShowType::all();
        header('Content-Type:application/json');
        echo json_encode($list_types);
    }
}


?>