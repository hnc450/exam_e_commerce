<?php
session_start();
use App\controllers\Controller;
use Container\Dic;
use Helper\Build\Database;
use Router\Router;
use Service\AuthService;

   require dirname(__DIR__). DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

   require dirname(__DIR__). DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'web.php';
   require dirname(__DIR__). DIRECTORY_SEPARATOR . 'routes' . DIRECTORY_SEPARATOR . 'api.php';
   Database::Instance()->run();

   Dic::set(Database::class, Database::Instance());
   Dic::set(Controller::class, new Controller());
   Dic::set(AuthService::class, new AuthService());
   
   Router::matcher();
?>