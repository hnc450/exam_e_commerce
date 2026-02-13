<?php

  use App\controllers\HomeController;
use App\controllers\UserController;
use Router\Router;

  Router::get('/',[HomeController::class,'index']);
  Router::get('/about',[HomeController::class,'about']);
  Router::get('/contact',[HomeController::class,'contact']);  
  Router::get('/login',[HomeController::class,'login']);
  Router::get('/register',[HomeController::class,'register']);


  Router::post('/login',[UserController::class,'login']);
  Router::post('/register',[UserController::class,'register']);

  
?>