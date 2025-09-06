<?php
require_once __DIR__.'../../vendor/autoload.php';
require_once __DIR__.'../../Models/Show.php';


class Showcontroller{
    public function __construct()
    {
        
    }

    public function list(){ 
        $list = Show::with(['rating', 'type', 'actors', 'directors', 'countries', 'categories'])
                ->limit(10)
                ->get();

        header('Content-Type:application/json');
        if($list->count()>0){
            echo json_encode($list->toArray());
        }
        else{
            http_response_code(404);
            echo json_encode(["message"=>"Aucun film actuellement"]);
        }
    }

    public function getshow($id){
        $show=Show::with(['rating', 'type', 'actors', 'directors', 'countries', 'categories'])->find($id);
        header('Content-Type:application/json');
        if($show){
            echo json_encode($show);
        }
        else{
            echo json_encode(["message"=>"Aucun film correspondant"]);
        }
    }

}

?>