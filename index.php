<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/vendor/autoload.php';

require_once __DIR__ . '/config/database.php';

$router=new AltoRouter();

require_once __DIR__ . '/routes/actorroute.php';
require_once __DIR__ . '/routes/categorieroute.php';
require_once __DIR__.'/routes/countryroute.php';
require_once __DIR__.'/routes/directorroute.php';
require_once __DIR__.'/routes/ratingroute.php';
require_once __DIR__.'/routes/Showroute.php';

$match = $router->match();

if ($match && is_callable($match['target'])) {
    call_user_func_array($match['target'], $match['params']);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Page non trouvée']);
}
?>