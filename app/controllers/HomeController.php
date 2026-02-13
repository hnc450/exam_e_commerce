<?php

   namespace App\controllers;

   use App\View;
use Container\Dic;
use Service\AuthService;

  class HomeController  extends Controller
  {

    public function index()
    {
      View::view('index');
    }

    public function login(){
      
      Dic::get(AuthService::class)->isLogin();
      View::view('login');
    }
    public function register(){
      View::view('register');
    }
    

    
  }

?>