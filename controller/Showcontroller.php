<?php
require_once __DIR__.'../../vendor/autoload.php';
require_once __DIR__.'../../Models/Show.php';


class Showcontroller{
    public function __construct()
    {
        
    }

    public function list($id = 1)
    {
    // Définit l'entête JSON pour la réponse (toujours en début pour être sûr)
    header('Content-Type: application/json');

    // 1) forcer $id en entier et s'assurer que la page minimum est 1
    $page = (int) $id;                  // convertit la valeur reçue en entier
    if ($page < 1) $page = 1;           // protège contre les valeurs négatives ou zéro

    // 2) taille de la "page" (nombre d'items par page)
    $perPage = 9;                      // nombre d'éléments à retourner par requête

    // 3) calcul de l'offset pour la requête SQL (page 1 -> offset 0)
    $offset = ($page - 1) * $perPage;   // détermine à partir de quel enregistrement commencer

    try {
        // 4) compter le total des films (requête SQL COUNT(), peu coûteuse en mémoire)
        $total = Show::count();         // nombre total d'entrées dans la table shows

        // 5) si l'offset dépasse le total, on renvoie une 404 (rien à afficher pour cette page)
        if ($offset >= $total && $total > 0) {
            http_response_code(404);
            echo json_encode([
                'message' => 'Aucun film pour cette page',
                'meta' => ['total' => $total]
            ]);
            return;
        }

        // 6) récupérer seulement les 12 films demandés + leurs relations (eager loading)
        $shows = Show::with(['rating', 'type', 'actors', 'directors', 'countries', 'categories'])
                     ->offset($offset)     // indique à la base l'offset (SQL OFFSET)
                     ->limit($perPage)     // indique à la base la limite (SQL LIMIT)
                     ->get();              // exécute la requête et récupère ces enregistrements

        // 7) renvoyer les données + métadonnées de pagination (page courante, total, etc.)
        http_response_code(200);
        echo json_encode([
            'data' => $shows->toArray(),                    // les 12 shows (ou moins si fin)
            'meta' => [
                'current_page' => $page,                    // page demandée
                'per_page' => $perPage,                     // taille de page
                'total' => $total,                          // total des films
                'last_page' => (int) ceil($total / $perPage) // nombre total de pages
            ]
        ]);
    } catch (\Exception $e) {
        // 8) si une exception survient (erreur DB etc.), on renvoie une 500 avec le message d'erreur
        http_response_code(500);
        echo json_encode([
            'message' => 'Erreur serveur',
            'error' => $e->getMessage()
        ]);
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