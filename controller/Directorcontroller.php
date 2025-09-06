<?php

require_once __DIR__.'../../Models/Director.php';
require_once __DIR__.'../../Models/Show.php';

class DirectorController{
    public function __construct()
    {
        
    }

    public function list(){
        $listdir=Director::all();
        header('Content-Type:application/json');
        echo json_encode($listdir);
    }

    public function getshowmade($id){
        $director = Director::findOrFail($id);
        $shows = $director->shows()->get();
        if($shows->count()>0){
            echo json_encode($shows->toArray());
        }else{
            echo json_encode(['message'=>'Directeur sans film']);
        }
    }
}
?>