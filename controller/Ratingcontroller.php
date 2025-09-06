<?php

require_once __DIR__.'../../Models/Rating.php';

class RatingController{
    public function __construct()
    {
        
    }

    public function list(){
        $listrating=Rating::all();
        header('Content-Type:application/json');
        echo json_encode($listrating);
    }
}
?>