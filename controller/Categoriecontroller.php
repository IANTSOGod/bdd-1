<?php

require_once __DIR__.'../../Models/Categorie.php';

class Categoriecontroller{
    public function __construct()
    {
        
    }

    public function list(){
        $listcategorie=Categorie::all();
        header('Content-Type:application/json');
        echo json_encode($listcategorie);
    }
}


?>