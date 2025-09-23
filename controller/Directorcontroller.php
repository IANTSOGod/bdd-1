<?php

require_once __DIR__.'../../Models/Director.php';
require_once __DIR__.'../../Models/Show.php';

class DirectorController{
    public function __construct()
    {
        
    }

    public function list($id){
    $page = (int) $id;                  // convertit la valeur reçue en entier
    if ($page < 1) $page = 1;           // protège contre les valeurs négatives ou zéro
    // 2) taille de la "page" (nombre d'items par page)
    $perPage = 18;                      // nombre d'éléments à retourner par requête
    // 3) calcul de l'offset pour la requête SQL (page 1 -> offset 0)
    $offset = ($page - 1) * $perPage;   // détermine à partir de quel enregistrement commencer

   try{
        $total=Director::count();
        header('Content-Type:application/json');
        if ($offset >= $total && $total > 0) {
            http_response_code(404);
            echo json_encode([
                'message' => 'Aucun directeur pour cette page',
                'meta' => ['total' => $total]
            ]);
            return;
        }
        $listdirector=Director::with([])->offset($offset)->limit($perPage)->get();
        http_response_code(200);
        echo json_encode([
            'data' => $listdirector->toArray(),                    // les 12 shows (ou moins si fin)
            'meta' => [
                'current_page' => $page,                    // page demandée
                'per_page' => $perPage,                     // taille de page
                'total' => $total,                          // total des films
                'last_page' => (int) ceil($total / $perPage) // nombre total de pages
            ]
        ]);
    }
    catch(Exception $e){
       http_response_code(500);
        echo json_encode([
            'message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ]);       
    }       
    }

    public function getshowmade($id){
        $director = Director::findOrFail($id);
         $shows = $director->shows()->with([
            'rating',
            'type', 
            'countries',
            'categories',
            'actors',
            'directors'
        ])->get();
        if($shows->count()>0){
            echo json_encode($shows->toArray());
        }else{
            echo json_encode(['message'=>'Directeur sans film']);
        }
    }
}
?>