<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// === Activer CORS ===
// Autoriser ton frontend (⚠️ en dev "*" fonctionne, en prod mets l'URL exacte de ton front)
header("Access-Control-Allow-Origin: *");

// Méthodes autorisées
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

// Headers autorisés
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Si la requête est OPTIONS (préflight), on répond directement
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/vendor/autoload.php';

require_once __DIR__ . '/config/database.php';

$router=new AltoRouter();

require_once __DIR__ . '/routes/actorroute.php';
require_once __DIR__ . '/routes/categorieroute.php';
require_once __DIR__.'/routes/countryroute.php';
require_once __DIR__.'/routes/directorroute.php';
require_once __DIR__.'/routes/ratingroute.php';
require_once __DIR__.'/routes/Showroute.php';
require_once __DIR__.'/routes/Showtyperoute.php';

$match = $router->match();

if ($match && is_callable($match['target'])) {
    call_user_func_array($match['target'], $match['params']);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Page non trouvée']);
}
?>