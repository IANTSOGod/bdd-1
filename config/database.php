<?php

use Illuminate\Database\Capsule\Manager as Capsule;


$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$capsule = new Capsule;

$capsule->addConnection([
    'driver'    => $_ENV['DB_DRIVER'],
    'host'      => $_ENV['DB_HOST'],   
    'port'      => $_ENV['DB_PORT'],
    'database'  => $_ENV['DB_DATABASE'],     
    'username'  => $_ENV['DB_USERNAME'],
    'password'  => $_ENV['DB_PASSWORD'], 
    'charset'   => 'utf8',
    'prefix'    => '',
    'schema'    => 'public',
]);

$capsule->setAsGlobal();

$capsule->bootEloquent();

///creation table user
// Capsule::schema()->create('user', function ($table) {
//     $table->increments('id');        // clé primaire auto-incrément
//     $table->string('name', 100);
//     $table->string('email', 100)->unique();
//     $table->string('password',100);
// });

return $capsule;