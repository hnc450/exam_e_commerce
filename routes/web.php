<?php

  use App\controllers\HomeController;
  use Router\Router;

  Router::get('/',[HomeController::class,'index']);
  Router::get('/about',[HomeController::class,'about']);
  Router::get('/contact',[HomeController::class,'contact']);  
  Router::get('/login',[HomeController::class,'login']);
  Router::get('/register',[HomeController::class,'register']);


  Router::post('/login',[HomeController::class,'login']);
  Router::post('/register',[HomeController::class,'register']);

  
?>